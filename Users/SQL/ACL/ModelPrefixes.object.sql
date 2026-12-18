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

WITH model_prefixes_recursive_acl(table_type, table_id, table_index, prefixed_models, model_code) AS (
	SELECT
		table_a.table_type,
		table_a.table_id,
		table_a.table_index,
		table_a.prefixed_models,
		table_a.model_code
	FROM (
		SELECT
			'__blank' AS table_type,
			0 AS table_id,
			'' AS table_index,
			'' AS prefixed_models,
			'' AS model_code

		<% !empty ($roles) %>
			UNION

			SELECT
				'roles' AS table_type,
				um_rolmpr_role_id AS table_id,
				concat_ws('::', um_rolmpr_id) AS table_index,
				um_rolmpr_prefixes AS prefixed_models,
				null model_code
			FROM public.um_role_model_prefixes a1a
			WHERE um_rolmpr_tenant_id = <% int $tenant_id %>
				AND um_rolmpr_role_id IN (<% in $roles %>)
				AND um_rolmpr_inactive = 0

			UNION

			SELECT
				'roles' AS table_type,
				um_rolmdl_role_id AS table_id,
				concat_ws('::', um_rolmdl_module_code, um_rolmdl_module_id, um_rolmdl_model_id) AS table_index,
				null AS prefixed_models,
				a1c.sm_model_code model_code
			FROM public.um_role_model_module_ids a1b
			INNER JOIN public.sm_models a1c ON a1b.um_rolmdl_model_id = a1c.sm_model_id
			WHERE um_rolmdl_tenant_id = <% int $tenant_id %>
				AND um_rolmdl_role_id IN (<% in $roles %>)
				AND um_rolmdl_inactive = 0
		<% end !empty %>

		<% !empty ($teams) %>
			UNION

			SELECT
				'teams' AS table_type,
				um_temmpr_team_id AS table_id,
				concat_ws('::', um_temmpr_id) AS table_index,
				um_temmpr_prefixes AS prefixed_models,
				null model_code
			FROM public.um_team_model_prefixes b1a
			WHERE um_temmpr_tenant_id = <% int $tenant_id %>
				AND um_temmpr_team_id IN (<% in $teams %>)
				AND um_temmpr_inactive = 0

			UNION

			SELECT
				'teams' AS table_type,
				um_temmdl_team_id AS table_id,
				concat_ws('::', um_temmdl_module_code, um_temmdl_module_id, um_temmdl_model_id) AS table_index,
				null AS prefixed_models,
				b1c.sm_model_code model_code
			FROM public.um_team_model_module_ids b1b
			INNER JOIN public.sm_models b1c ON b1b.um_temmdl_model_id = b1c.sm_model_id
			WHERE um_temmdl_tenant_id = <% int $tenant_id %>
				AND um_temmdl_team_id IN (<% in $teams %>)
				AND um_temmdl_inactive = 0
		<% end !empty %>

		<% !empty ($realms) %>
			UNION

			SELECT
				'realms' AS table_type,
				um_reampr_um_realm_id AS table_id,
				concat_ws('::', um_reampr_id) AS table_index,
				um_reampr_prefixes AS prefixed_models,
				null model_code
			FROM public.um_realm_model_prefixes c1a
			WHERE um_reampr_tenant_id = <% int $tenant_id %>
				AND um_reampr_um_realm_id IN (<% in $realms %>)
				AND um_reampr_inactive = 0

			UNION

			SELECT
				'realms' AS table_type,
				um_reamdl_um_realm_id AS table_id,
				concat_ws('::', um_reamdl_module_code, um_reamdl_module_id, um_reamdl_model_id) AS table_index,
				null AS prefixed_models,
				c1c.sm_model_code model_code
			FROM public.um_realm_model_module_ids c1b
			INNER JOIN public.sm_models c1c ON c1b.um_reamdl_model_id = c1c.sm_model_id
			WHERE um_reamdl_tenant_id = <% int $tenant_id %>
				AND um_reamdl_um_realm_id IN (<% in $realms %>)
				AND um_reamdl_inactive = 0
		<% end !empty %>

		<% !empty ($domains) %>
			UNION

			SELECT
				'domains' AS table_type,
				um_dommpr_um_domain_id AS table_id,
				concat_ws('::', um_dommpr_id) AS table_index,
				um_dommpr_prefixes AS prefixed_models,
				null model_code
			FROM public.um_domain_model_prefixes d1a
			WHERE um_dommpr_tenant_id = <% int $tenant_id %>
				AND um_dommpr_um_domain_id IN (<% in $domains %>)
				AND um_dommpr_inactive = 0

			UNION

			SELECT
				'domains' AS table_type,
				um_dommdl_um_domain_id AS table_id,
				concat_ws('::', um_dommdl_module_code, um_dommdl_module_id, um_dommdl_model_id) AS table_index,
				null AS prefixed_models,
				d1c.sm_model_code model_code
			FROM public.um_domain_model_module_ids d1b
			INNER JOIN public.sm_models d1c ON d1b.um_dommdl_model_id = d1c.sm_model_id
			WHERE um_dommdl_tenant_id = <% int $tenant_id %>
				AND um_dommdl_um_domain_id IN (<% in $domains %>)
				AND um_dommdl_inactive = 0
		<% end !empty %>

		<% !empty ($classifications) %>
			UNION

			SELECT
				'classifications' AS table_type,
				um_clsmpr_um_classification_id AS table_id,
				concat_ws('::', um_clsmpr_id) AS table_index,
				um_clsmpr_prefixes AS prefixed_models,
				null model_code
			FROM public.um_classification_model_prefixes e1a
			WHERE um_clsmpr_tenant_id = <% int $tenant_id %>
				AND um_clsmpr_um_classification_id IN (<% in $classifications %>)
				AND um_clsmpr_inactive = 0

			UNION

			SELECT
				'classifications' AS table_type,
				um_clsmdl_um_classification_id AS table_id,
				concat_ws('::', um_clsmdl_module_code, um_clsmdl_module_id, um_clsmdl_model_id) AS table_index,
				null AS prefixed_models,
				e1c.sm_model_code model_code
			FROM public.um_classification_model_module_ids e1b
			INNER JOIN public.sm_models e1c ON e1b.um_clsmdl_model_id = e1c.sm_model_id
			WHERE um_clsmdl_tenant_id = <% int $tenant_id %>
				AND um_clsmdl_um_classification_id IN (<% in $classifications %>)
				AND um_clsmdl_inactive = 0
		<% end !empty %>
	) table_a
)
