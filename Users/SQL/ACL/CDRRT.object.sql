<% php %>
	$__generated_options = \SQL2::validate([
		'tenant_id' => ['required' => true, 'domain' => 'tenant_id'],
		'roles' => ['sometimes' => true, 'domain' => 'role_id[]'],
		'teams' => ['sometimes' => true, 'domain' => 'team_id[]'],
		'realms' => ['sometimes' => true, 'domain' => 'realm_id[]'],
		'domains' => ['sometimes' => true, 'domain' => 'domain_id[]'],
		'classifications' => ['sometimes' => true, 'domain' => 'classification_id[]'],
    ], $__generated_options);
	extract($__generated_options, EXTR_OVERWRITE);
<% end php %>

WITH RECURSIVE roles_recursive_acl(table_type, table_id) AS (
	SELECT
		table_a.table_type,
		table_a.table_id,
		0 AS level_id
	FROM (
		SELECT
			'__blank' AS table_type,
			0 AS table_id,
			0 AS child_id

		<% !empty ($roles) %>
			UNION

			SELECT
				'roles' AS table_type,
				um_role_id AS table_id,
				0 AS child_id
			FROM public.um_roles a1
			WHERE um_role_tenant_id = <% int $tenant_id %>
				AND um_role_id IN (<% in $roles %>)
		<% end !empty %>

		<% !empty ($teams) %>
			UNION

			SELECT
				'teams' AS table_type,
				um_team_id AS table_id,
				0 AS child_id
			FROM public.um_user_teams b1
			WHERE um_team_tenant_id = <% int $tenant_id %>
				AND um_team_id IN (<% in $teams %>)
		<% end !empty %>

		<% !empty ($realms) %>
			UNION

			SELECT
				'realms' AS table_type,
				um_realm_id AS table_id,
				0 AS child_id
			FROM public.um_realms c1
			WHERE um_realm_tenant_id = <% int $tenant_id %>
				AND um_realm_id IN (<% in $realms %>)
		<% end !empty %>

		<% !empty ($domains) %>
			UNION

			SELECT
				'domains' AS table_type,
				um_domain_id AS table_id,
				0 AS child_id
			FROM public.um_domains d1
			WHERE um_domain_tenant_id = <% int $tenant_id %>
				AND um_domain_id IN (<% in $domains %>)
		<% end !empty %>

		<% !empty ($classifications) %>
			UNION

			SELECT
				'classifications' AS table_type,
				um_classification_id AS table_id,
				0 AS child_id
			FROM public.um_classifications e1
			WHERE um_classification_tenant_id = <% int $tenant_id %>
				AND um_classification_id IN (<% in $classifications %>)
		<% end !empty %>
	) table_a

	UNION

	SELECT
		table_b.table_type,
		table_b.table_id,
		a2a.level_id + 1 AS level_id
	FROM (
		SELECT
			'__blank2' AS table_type,
			0 AS table_id,
			0 AS child_id

		<% !empty ($roles) %>
			UNION

			SELECT
				'roles' AS table_type,
				um_rolrol_parent_role_id AS table_id,
				um_rolrol_child_role_id AS child_id
			FROM public.um_role_children a2
			WHERE um_rolrol_tenant_id = <% int $tenant_id %>
		<% end !empty %>

		<% !empty ($teams) %>
			UNION

			SELECT
				'teams' AS table_type,
				um_temtem_parent_team_id AS table_id,
				um_temtem_child_team_id AS child_id
			FROM public.um_team_children b2
			WHERE um_temtem_tenant_id = <% int $tenant_id %>
		<% end !empty %>

		<% !empty ($realms) %>
			UNION

			SELECT
				'realms' AS table_type,
				um_rearea_parent_um_realm_id AS table_id,
				um_rearea_child_um_realm_id AS child_id
			FROM public.um_realm_children c2
			WHERE um_rearea_tenant_id = <% int $tenant_id %>
		<% end !empty %>

		<% !empty ($domains) %>
			UNION

			SELECT
				'domains' AS table_type,
				um_domdom_parent_um_domain_id AS table_id,
				um_domdom_child_um_domain_id AS child_id
			FROM public.um_domain_children d2
			WHERE um_domdom_tenant_id = <% int $tenant_id %>
		<% end !empty %>

		<% !empty ($classifications) %>
			UNION

			SELECT
				'classifications' AS table_type,
				um_clscls_parent_um_classification_id AS table_id,
				um_clscls_child_um_classification_id AS child_id
			FROM public.um_classification_children e2
			WHERE um_clscls_tenant_id = <% int $tenant_id %>
		<% end !empty %>
	) table_b
	JOIN roles_recursive_acl a2a ON a2a.table_type = table_b.table_type AND a2a.table_id = table_b.child_id
)
