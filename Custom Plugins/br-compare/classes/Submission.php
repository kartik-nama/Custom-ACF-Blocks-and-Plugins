<?php

use Dompdf\Dompdf;

class BrokerSubmission{

	const BR_LIMIT = 3;

	private
		$wpdb,
		$id,
		$plugin_dir,
		$attachment_path,
		$tbl_name = 'broker_providers_submissions',
		$providers_tbl,
		$imagick_loaded,
		$db_submission_data = [],
		$db_broker_field_names = [],
		$counter = 0;

	public
		$hash,
		$post,
		$textdomain = 'bankshopper',
		$records_found, //records found during search
		$rpp, //records per page (listing output)
		$cp, //current page (listing output)
		$total_pages, // (listing output)
		$current_date,
		$providers,
		$client_data_sanitized = [],
		$bankshooper_logo = "data:image/svg+xml;base64,PD94bWwgdmVyc2lvbj0iMS4wIiBlbmNvZGluZz0iVVRGLTgiPz4NCjxzdmcgd2lkdGg9IjI2MHB4IiBoZWlnaHQ9IjQzcHgiIHZpZXdCb3g9IjAgMCAyNjAgNDMiIHZlcnNpb249IjEuMSIgeG1sbnM9Imh0dHA6Ly93d3cudzMub3JnLzIwMDAvc3ZnIiB4bWxuczp4bGluaz0iaHR0cDovL3d3dy53My5vcmcvMTk5OS94bGluayI+DQogICAgPCEtLSBHZW5lcmF0b3I6IFNrZXRjaCA1MS4yICg1NzUxOSkgLSBodHRwOi8vd3d3LmJvaGVtaWFuY29kaW5nLmNvbS9za2V0Y2ggLS0+DQogICAgPHRpdGxlPmxvZ28vYmFua3Nob3BwZXJiZSBvbGQ8L3RpdGxlPg0KICAgIDxkZXNjPkNyZWF0ZWQgd2l0aCBTa2V0Y2guPC9kZXNjPg0KICAgIDxkZWZzPjwvZGVmcz4NCiAgICA8ZyBpZD0ibG9nby9iYW5rc2hvcHBlcmJlLW9sZCIgc3Ryb2tlPSJub25lIiBzdHJva2Utd2lkdGg9IjEiIGZpbGw9Im5vbmUiIGZpbGwtcnVsZT0iZXZlbm9kZCI+DQogICAgICAgIDxnIGlkPSJsb2dvL2JhbmtzaG9wcGVyYmUtZGVmYXVsdCIgdHJhbnNmb3JtPSJ0cmFuc2xhdGUoMi4wMDAwMDAsIDkuMDAwMDAwKSI+DQogICAgICAgICAgICA8cGF0aCBkPSJNMC40NDIsMjUgTDEzLjgzNiwyNSBDMTguNTM1LDI1IDIxLjAxNCwyMi4wNCAyMS4wMTQsMTguMzQgQzIxLjAxNCwxNS4yMzIgMTguOTA1LDEyLjY3OSAxNi4yNzgsMTIuMjcyIEMxOC42MDksMTEuNzkxIDIwLjUzMyw5LjcxOSAyMC41MzMsNi42MTEgQzIwLjUzMywzLjMxOCAxOC4xMjgsMC4zMjEgMTMuNDI5LDAuMzIxIEwwLjQ0MiwwLjMyMSBMMC40NDIsMjUgWiBNNS42OTYsMTAuMjM3IEw1LjY5Niw0Ljc5OCBMMTIuMjgyLDQuNzk4IEMxNC4wNTgsNC43OTggMTUuMTY4LDUuOTgyIDE1LjE2OCw3LjQ5OSBDMTUuMTY4LDkuMDkgMTQuMDU4LDEwLjIzNyAxMi4yODIsMTAuMjM3IEw1LjY5NiwxMC4yMzcgWiBNNS42OTYsMjAuNTIzIEw1LjY5NiwxNC43MTQgTDEyLjQ2NywxNC43MTQgQzE0LjUzOSwxNC43MTQgMTUuNjQ5LDE2LjA0NiAxNS42NDksMTcuNiBDMTUuNjQ5LDE5LjM3NiAxNC40NjUsMjAuNTIzIDEyLjQ2NywyMC41MjMgTDUuNjk2LDIwLjUyMyBaIE0zNC40OTIsMjUgTDM5LjE5MSwyNSBMMzkuMTkxLDEzLjQ1NiBDMzkuMTkxLDguMzEzIDM1LjQ1NCw2LjY4NSAzMS4zODQsNi42ODUgQzI4LjU3Miw2LjY4NSAyNS43Niw3LjU3MyAyMy41NzcsOS40OTcgTDI1LjM1MywxMi42NDIgQzI2Ljg3LDExLjIzNiAyOC42NDYsMTAuNTMzIDMwLjU3LDEwLjUzMyBDMzIuOTM4LDEwLjUzMyAzNC40OTIsMTEuNzE3IDM0LjQ5MiwxMy41MyBMMzQuNDkyLDE2LjAwOSBDMzMuMzA4LDE0LjU2NiAzMS4xOTksMTMuODI2IDI4LjgzMSwxMy44MjYgQzI1Ljk4MiwxMy44MjYgMjIuNjE1LDE1LjM0MyAyMi42MTUsMTkuNTI0IEMyMi42MTUsMjMuNTIgMjUuOTgyLDI1LjQ0NCAyOC44MzEsMjUuNDQ0IEMzMS4xNjIsMjUuNDQ0IDMzLjI3MSwyNC41OTMgMzQuNDkyLDIzLjE1IEwzNC40OTIsMjUgWiBNMzQuNDkyLDIwLjcwOCBDMzMuNzE1LDIxLjc0NCAzMi4yMzUsMjIuMjYyIDMwLjcxOCwyMi4yNjIgQzI4Ljg2OCwyMi4yNjIgMjcuMzUxLDIxLjMgMjcuMzUxLDE5LjYzNSBDMjcuMzUxLDE3Ljg5NiAyOC44NjgsMTYuOTM0IDMwLjcxOCwxNi45MzQgQzMyLjIzNSwxNi45MzQgMzMuNzE1LDE3LjQ1MiAzNC40OTIsMTguNDg4IEwzNC40OTIsMjAuNzA4IFogTTU0LjgxNSwyNSBMNTkuNTE0LDI1IEw1OS41MTQsMTIuMzgzIEM1OS41MTQsOC45MDUgNTcuNjI3LDYuNjg1IDUzLjcwNSw2LjY4NSBDNTAuNzgyLDYuNjg1IDQ4LjU5OSw4LjA5MSA0Ny40NTIsOS40NiBMNDcuNDUyLDcuMTI5IEw0Mi43NTMsNy4xMjkgTDQyLjc1MywyNSBMNDcuNDUyLDI1IEw0Ny40NTIsMTIuOTc1IEM0OC4yMjksMTEuOTAyIDQ5LjY3MiwxMC44NjYgNTEuNTIyLDEwLjg2NiBDNTMuNTIsMTAuODY2IDU0LjgxNSwxMS43MTcgNTQuODE1LDE0LjE5NiBMNTQuODE1LDI1IFogTTc0LjY1Njk5OTksMjUgTDgwLjUzOTk5OTksMjUgTDczLjI1MDk5OTksMTUuMjMyIEw4MC4zMTc5OTk5LDcuMTI5IEw3NC41NDU5OTk5LDcuMTI5IEw2Ny43NzQ5OTk5LDE1LjA4NCBMNjcuNzc0OTk5OSwwLjMyMSBMNjMuMDc1OTk5OSwwLjMyMSBMNjMuMDc1OTk5OSwyNSBMNjcuNzc0OTk5OSwyNSBMNjcuNzc0OTk5OSwyMC40MTIgTDY5LjkyMDk5OTksMTguMTE4IEw3NC42NTY5OTk5LDI1IFogTTc5Ljk1Nzk5OTksMjIuNjY5IEM4MS44NDQ5OTk5LDI0LjQwOCA4NC44NDE5OTk5LDI1LjQ0NCA4Ny45NDk5OTk5LDI1LjQ0NCBDOTIuOTA3OTk5OSwyNS40NDQgOTUuNjgyOTk5OSwyMi45NjUgOTUuNjgyOTk5OSwxOS43MDkgQzk1LjY4Mjk5OTksMTUuMjY5IDkxLjU3NTk5OTksMTQuNDU1IDg4LjUwNDk5OTksMTMuODYzIEM4Ni41MDY5OTk5LDEzLjQ1NiA4NS4xMDA5OTk5LDEzLjA0OSA4NS4xMDA5OTk5LDExLjkzOSBDODUuMTAwOTk5OSwxMC45MDMgODYuMjEwOTk5OSwxMC4yNzQgODcuOTEyOTk5OSwxMC4yNzQgQzkwLjA5NTk5OTksMTAuMjc0IDkyLjEzMDk5OTksMTEuMTk5IDkzLjIwMzk5OTksMTIuMzQ2IEw5NS4wOTA5OTk5LDkuMTI3IEM5My4zMTQ5OTk5LDcuNzIxIDkwLjkwOTk5OTksNi42ODUgODcuODc1OTk5OSw2LjY4NSBDODMuMTc2OTk5OSw2LjY4NSA4MC41NDk5OTk5LDkuMzEyIDgwLjU0OTk5OTksMTIuMzA5IEM4MC41NDk5OTk5LDE2LjU2NCA4NC41MDg5OTk5LDE3LjMwNCA4Ny41Nzk5OTk5LDE3Ljg5NiBDODkuNjE0OTk5OSwxOC4zMDMgOTEuMTY4OTk5OSwxOC43NDcgOTEuMTY4OTk5OSwyMC4wMDUgQzkxLjE2ODk5OTksMjEuMTE1IDkwLjIwNjk5OTksMjEuODE4IDg4LjE3MTk5OTksMjEuODE4IEM4NS45NTE5OTk5LDIxLjgxOCA4My4yODc5OTk5LDIwLjU5NyA4MS45OTI5OTk5LDE5LjM3NiBMNzkuOTU3OTk5OSwyMi42NjkgWiBNMTEwLjE2LDI1IEwxMTQuODU5LDI1IEwxMTQuODU5LDEyLjMwOSBDMTE0Ljg1OSw4LjgzMSAxMTIuOTcyLDYuNjg1IDEwOS4wNSw2LjY4NSBDMTA2LjEyNyw2LjY4NSAxMDMuOTA3LDguMDkxIDEwMi43Niw5LjQ2IEwxMDIuNzYsMC4zMjEgTDk4LjA2MDk5OTksMC4zMjEgTDk4LjA2MDk5OTksMjUgTDEwMi43NiwyNSBMMTAyLjc2LDEyLjk3NSBDMTAzLjU3NCwxMS45MDIgMTA1LjAxNywxMC44NjYgMTA2LjgzLDEwLjg2NiBDMTA4Ljg2NSwxMC44NjYgMTEwLjE2LDExLjY0MyAxMTAuMTYsMTQuMTIyIEwxMTAuMTYsMjUgWiBNMTI2LjcwOSwyNS40NDQgQzEzMi42MjksMjUuNDQ0IDEzNi4xODEsMjEuMTUyIDEzNi4xODEsMTYuMDQ2IEMxMzYuMTgxLDEwLjk3NyAxMzIuNjI5LDYuNjg1IDEyNi43MDksNi42ODUgQzEyMC44MjYsNi42ODUgMTE3LjI3NCwxMC45NzcgMTE3LjI3NCwxNi4wNDYgQzExNy4yNzQsMjEuMTUyIDEyMC44MjYsMjUuNDQ0IDEyNi43MDksMjUuNDQ0IEwxMjYuNzA5LDI1LjQ0NCBaIE0xMjYuNzA5LDIxLjI2MyBDMTIzLjc4NiwyMS4yNjMgMTIyLjE1OCwxOC44NTggMTIyLjE1OCwxNi4wNDYgQzEyMi4xNTgsMTMuMjcxIDEyMy43ODYsMTAuODY2IDEyNi43MDksMTAuODY2IEMxMjkuNjMyLDEwLjg2NiAxMzEuMjk3LDEzLjI3MSAxMzEuMjk3LDE2LjA0NiBDMTMxLjI5NywxOC44NTggMTI5LjYzMiwyMS4yNjMgMTI2LjcwOSwyMS4yNjMgTDEyNi43MDksMjEuMjYzIFogTTE0My4yNTgsMzEuODA4IEwxNDMuMjU4LDIyLjcwNiBDMTQ0LjcwMSwyNC41NTYgMTQ2LjY2MiwyNS40NDQgMTQ4Ljc3MSwyNS40NDQgQzE1My4zNTksMjUuNDQ0IDE1Ni42ODksMjIuMDAzIDE1Ni42ODksMTYuMDQ2IEMxNTYuNjg5LDEwLjA4OSAxNTMuMzU5LDYuNjg1IDE0OC43NzEsNi42ODUgQzE0Ni41ODgsNi42ODUgMTQ0LjYyNyw3LjY0NyAxNDMuMjU4LDkuMzg2IEwxNDMuMjU4LDcuMTI5IEwxMzguNTU5LDcuMTI5IEwxMzguNTU5LDMxLjgwOCBMMTQzLjI1OCwzMS44MDggWiBNMTUxLjgwNSwxNi4wNDYgQzE1MS44MDUsMTkuMTU0IDE0OS45OTIsMjEuMjYzIDE0Ny4yOTEsMjEuMjYzIEMxNDUuNzc0LDIxLjI2MyAxNDQuMDM1LDIwLjMzOCAxNDMuMjU4LDE5LjIyOCBMMTQzLjI1OCwxMi45MDEgQzE0NC4wMzUsMTEuNzU0IDE0NS43NzQsMTAuODY2IDE0Ny4yOTEsMTAuODY2IEMxNDkuOTkyLDEwLjg2NiAxNTEuODA1LDEyLjk3NSAxNTEuODA1LDE2LjA0NiBMMTUxLjgwNSwxNi4wNDYgWiBNMTYzLjgwMywzMS44MDggTDE2My44MDMsMjIuNzA2IEMxNjUuMjQ2LDI0LjU1NiAxNjcuMjA3LDI1LjQ0NCAxNjkuMzE2LDI1LjQ0NCBDMTczLjkwNCwyNS40NDQgMTc3LjIzNCwyMi4wMDMgMTc3LjIzNCwxNi4wNDYgQzE3Ny4yMzQsMTAuMDg5IDE3My45MDQsNi42ODUgMTY5LjMxNiw2LjY4NSBDMTY3LjEzMyw2LjY4NSAxNjUuMTcyLDcuNjQ3IDE2My44MDMsOS4zODYgTDE2My44MDMsNy4xMjkgTDE1OS4xMDQsNy4xMjkgTDE1OS4xMDQsMzEuODA4IEwxNjMuODAzLDMxLjgwOCBaIE0xNzIuMzUsMTYuMDQ2IEMxNzIuMzUsMTkuMTU0IDE3MC41MzcsMjEuMjYzIDE2Ny44MzYsMjEuMjYzIEMxNjYuMzE5LDIxLjI2MyAxNjQuNTgsMjAuMzM4IDE2My44MDMsMTkuMjI4IEwxNjMuODAzLDEyLjkwMSBDMTY0LjU4LDExLjc1NCAxNjYuMzE5LDEwLjg2NiAxNjcuODM2LDEwLjg2NiBDMTcwLjUzNywxMC44NjYgMTcyLjM1LDEyLjk3NSAxNzIuMzUsMTYuMDQ2IEwxNzIuMzUsMTYuMDQ2IFogTTE3OC41MDIsMTYuMDQ2IEMxNzguNTAyLDIxLjc4MSAxODIuNjA5LDI1LjQ0NCAxODguMDQ4LDI1LjQ0NCBDMTkwLjgyMywyNS40NDQgMTkzLjYzNSwyNC41OTMgMTk1LjQxMSwyMi45NjUgTDE5My4zMzksMTkuOTMxIEMxOTIuMTkyLDIxLjA0MSAxOTAuMjMxLDIxLjcwNyAxODguNTY2LDIxLjcwNyBDMTg1LjUzMiwyMS43MDcgMTgzLjcxOSwxOS44MiAxODMuNDIzLDE3LjU2MyBMMTk2LjcwNiwxNy41NjMgTDE5Ni43MDYsMTYuNTI3IEMxOTYuNzA2LDEwLjY4MSAxOTMuMDgsNi42ODUgMTg3Ljc1Miw2LjY4NSBDMTgyLjMxMyw2LjY4NSAxNzguNTAyLDEwLjg2NiAxNzguNTAyLDE2LjA0NiBMMTc4LjUwMiwxNi4wNDYgWiBNMTg3Ljc1MiwxMC40MjIgQzE5MC44NiwxMC40MjIgMTkyLjA0NCwxMi42NzkgMTkyLjE1NSwxNC4zODEgTDE4My4zNDksMTQuMzgxIEMxODMuNTcxLDEyLjYwNSAxODQuODI5LDEwLjQyMiAxODcuNzUyLDEwLjQyMiBMMTg3Ljc1MiwxMC40MjIgWiBNMTk5LjAxLDI1IEwyMDMuNzA5LDI1IEwyMDMuNzA5LDEzLjE5NyBDMjA0LjQ4NiwxMi4wNSAyMDYuNTU4LDExLjE2MiAyMDguMTEyLDExLjE2MiBDMjA4LjYzLDExLjE2MiAyMDkuMDc0LDExLjIzNiAyMDkuNDA3LDExLjMxIEwyMDkuNDA3LDYuNzIyIEMyMDcuMTg3LDYuNzIyIDIwNC45NjcsNy45OCAyMDMuNzA5LDkuNTcxIEwyMDMuNzA5LDcuMTI5IEwxOTkuMDEsNy4xMjkgTDE5OS4wMSwyNSBaIiBpZD0iQmFua3Nob3BwZXIiIGZpbGw9IiMwMDM0ODEiPjwvcGF0aD4NCiAgICAgICAgICAgIDxwYXRoIGQ9Ik0yMDcuNzM5LDIyLjQxIEMyMDcuNzM5LDI0LjAzOCAyMDkuMTA4LDI1LjQwNyAyMTAuNzM2LDI1LjQwNyBDMjEyLjM2NCwyNS40MDcgMjEzLjczMywyNC4wMzggMjEzLjczMywyMi40MSBDMjEzLjczMywyMC43ODIgMjEyLjM2NCwxOS40MTMgMjEwLjczNiwxOS40MTMgQzIwOS4xMDgsMTkuNDEzIDIwNy43MzksMjAuNzgyIDIwNy43MzksMjIuNDEgTDIwNy43MzksMjIuNDEgWiBNMjE2LjcwMywyNSBMMjIxLjQwMiwyNSBMMjIxLjQwMiwyMi43MDYgQzIyMi44MDgsMjQuNDgyIDIyNC43NjksMjUuNDQ0IDIyNi45MTUsMjUuNDQ0IEMyMzEuNDI5LDI1LjQ0NCAyMzQuODMzLDIyLjA0IDIzNC44MzMsMTYuMDgzIEMyMzQuODMzLDEwLjIzNyAyMzEuNDY2LDYuNjg1IDIyNi45MTUsNi42ODUgQzIyNC44MDYsNi42ODUgMjIyLjgwOCw3LjYxIDIyMS40MDIsOS40MjMgTDIyMS40MDIsMC4zMjEgTDIxNi43MDMsMC4zMjEgTDIxNi43MDMsMjUgWiBNMjIxLjQwMiwxOS4yNjUgTDIyMS40MDIsMTIuOTM4IEMyMjIuMTc5LDExLjc1NCAyMjMuOTE4LDEwLjg2NiAyMjUuNDM1LDEwLjg2NiBDMjI4LjE3MywxMC44NjYgMjI5Ljk4NiwxMi45NzUgMjI5Ljk4NiwxNi4wODMgQzIyOS45ODYsMTkuMTkxIDIyOC4xNzMsMjEuMjYzIDIyNS40MzUsMjEuMjYzIEMyMjMuOTE4LDIxLjI2MyAyMjIuMTc5LDIwLjQxMiAyMjEuNDAyLDE5LjI2NSBMMjIxLjQwMiwxOS4yNjUgWiBNMjM2LjEzOCwxNi4wNDYgQzIzNi4xMzgsMjEuNzgxIDI0MC4yNDUsMjUuNDQ0IDI0NS42ODQsMjUuNDQ0IEMyNDguNDU5LDI1LjQ0NCAyNTEuMjcxLDI0LjU5MyAyNTMuMDQ3LDIyLjk2NSBMMjUwLjk3NSwxOS45MzEgQzI0OS44MjgsMjEuMDQxIDI0Ny44NjcsMjEuNzA3IDI0Ni4yMDIsMjEuNzA3IEMyNDMuMTY4LDIxLjcwNyAyNDEuMzU1LDE5LjgyIDI0MS4wNTksMTcuNTYzIEwyNTQuMzQyLDE3LjU2MyBMMjU0LjM0MiwxNi41MjcgQzI1NC4zNDIsMTAuNjgxIDI1MC43MTYsNi42ODUgMjQ1LjM4OCw2LjY4NSBDMjM5Ljk0OSw2LjY4NSAyMzYuMTM4LDEwLjg2NiAyMzYuMTM4LDE2LjA0NiBMMjM2LjEzOCwxNi4wNDYgWiBNMjQ1LjM4OCwxMC40MjIgQzI0OC40OTYsMTAuNDIyIDI0OS42OCwxMi42NzkgMjQ5Ljc5MSwxNC4zODEgTDI0MC45ODUsMTQuMzgxIEMyNDEuMjA3LDEyLjYwNSAyNDIuNDY1LDEwLjQyMiAyNDUuMzg4LDEwLjQyMiBMMjQ1LjM4OCwxMC40MjIgWiIgaWQ9Ii5iZSIgZmlsbD0iIzAwOTRGNSI+PC9wYXRoPg0KICAgICAgICA8L2c+DQogICAgPC9nPg0KPC9zdmc+",
		$bankshopper_logo_dark = 'data:image/svg+xml;base64,PD94bWwgdmVyc2lvbj0iMS4wIiBlbmNvZGluZz0iVVRGLTgiPz4KPHN2ZyB3aWR0aD0iMjI1cHgiIGhlaWdodD0iMjlweCIgdmlld0JveD0iMCAwIDIyNSAyOSIgdmVyc2lvbj0iMS4xIiB4bWxucz0iaHR0cDovL3d3dy53My5vcmcvMjAwMC9zdmciIHhtbG5zOnhsaW5rPSJodHRwOi8vd3d3LnczLm9yZy8xOTk5L3hsaW5rIj4KICAgIDwhLS0gR2VuZXJhdG9yOiBTa2V0Y2ggNTEuMiAoNTc1MTkpIC0gaHR0cDovL3d3dy5ib2hlbWlhbmNvZGluZy5jb20vc2tldGNoIC0tPgogICAgPHRpdGxlPmxvZ28vYmFua3Nob3BwZXJiZSBkYXJrPC90aXRsZT4KICAgIDxkZXNjPkNyZWF0ZWQgd2l0aCBTa2V0Y2guPC9kZXNjPgogICAgPGRlZnM+PC9kZWZzPgogICAgPGcgaWQ9IlN5bWJvbHMiIHN0cm9rZT0ibm9uZSIgc3Ryb2tlLXdpZHRoPSIxIiBmaWxsPSJub25lIiBmaWxsLXJ1bGU9ImV2ZW5vZGQiPgogICAgICAgIDxnIGlkPSJoZWFkZXIvZGVza3RvcC1jb3B5IiB0cmFuc2Zvcm09InRyYW5zbGF0ZSgtMzkwLjAwMDAwMCwgLTE4LjAwMDAwMCkiPgogICAgICAgICAgICA8ZyBpZD0iaGVhZGVyIj4KICAgICAgICAgICAgICAgIDxnIGlkPSJOYXZiYXItQ29weSI+CiAgICAgICAgICAgICAgICAgICAgPGcgaWQ9ImxvZ28vYmFua3Nob3BwZXJiZS1kYXJrIiB0cmFuc2Zvcm09InRyYW5zbGF0ZSgzODguMDAwMDAwLCAxMC4wMDAwMDApIj4KICAgICAgICAgICAgICAgICAgICAgICAgPGcgaWQ9ImxvZ28vYmFua3Nob3BwZXJiZS1kZWZhdWx0IiB0cmFuc2Zvcm09InRyYW5zbGF0ZSgxLjc2OTIzMSwgNy45NTM0ODgpIj4KICAgICAgICAgICAgICAgICAgICAgICAgICAgIDxwYXRoIGQ9Ik0wLjM5MSwyMi4wOTMwMjMzIEwxMi4yMzk1Mzg1LDIyLjA5MzAyMzMgQzE2LjM5NjM0NjIsMjIuMDkzMDIzMyAxOC41ODkzMDc3LDE5LjQ3NzIwOTMgMTguNTg5MzA3NywxNi4yMDc0NDE5IEMxOC41ODkzMDc3LDEzLjQ2MDgzNzIgMTYuNzIzNjUzOCwxMS4yMDQ2OTc3IDE0LjM5OTc2OTIsMTAuODQ1MDIzMyBDMTYuNDYxODA3NywxMC40MTk5NTM1IDE4LjE2MzgwNzcsOC41ODg4ODM3MiAxOC4xNjM4MDc3LDUuODQyMjc5MDcgQzE4LjE2MzgwNzcsMi45MzIxODYwNSAxNi4wMzYzMDc3LDAuMjgzNjc0NDE5IDExLjg3OTUsMC4yODM2NzQ0MTkgTDAuMzkxLDAuMjgzNjc0NDE5IEwwLjM5MSwyMi4wOTMwMjMzIFogTTUuMDM4NzY5MjMsOS4wNDY2NTExNiBMNS4wMzg3NjkyMyw0LjI0MDA5MzAyIEwxMC44NjQ4NDYyLDQuMjQwMDkzMDIgQzEyLjQzNTkyMzEsNC4yNDAwOTMwMiAxMy40MTc4NDYyLDUuMjg2NDE4NiAxMy40MTc4NDYyLDYuNjI3MDIzMjYgQzEzLjQxNzg0NjIsOC4wMzMwMjMyNiAxMi40MzU5MjMxLDkuMDQ2NjUxMTYgMTAuODY0ODQ2Miw5LjA0NjY1MTE2IEw1LjAzODc2OTIzLDkuMDQ2NjUxMTYgWiBNNS4wMzg3NjkyMywxOC4xMzY2MDQ3IEw1LjAzODc2OTIzLDEzLjAwMzA2OTggTDExLjAyODUsMTMuMDAzMDY5OCBDMTIuODYxNDIzMSwxMy4wMDMwNjk4IDEzLjg0MzM0NjIsMTQuMTgwMTg2IDEzLjg0MzM0NjIsMTUuNTUzNDg4NCBDMTMuODQzMzQ2MiwxNy4xMjI5NzY3IDEyLjc5NTk2MTUsMTguMTM2NjA0NyAxMS4wMjg1LDE4LjEzNjYwNDcgTDUuMDM4NzY5MjMsMTguMTM2NjA0NyBaIE0zMC41MTIxNTM4LDIyLjA5MzAyMzMgTDM0LjY2ODk2MTUsMjIuMDkzMDIzMyBMMzQuNjY4OTYxNSwxMS44OTEzNDg4IEMzNC42Njg5NjE1LDcuMzQ2MzcyMDkgMzEuMzYzMTUzOCw1LjkwNzY3NDQyIDI3Ljc2Mjc2OTIsNS45MDc2NzQ0MiBDMjUuMjc1MjMwNyw1LjkwNzY3NDQyIDIyLjc4NzY5MjMsNi42OTI0MTg2IDIwLjg1NjU3NjksOC4zOTI2OTc2NyBMMjIuNDI3NjUzOCwxMS4xNzIgQzIzLjc2OTYxNTQsOS45Mjk0ODgzNyAyNS4zNDA2OTIzLDkuMzA4MjMyNTYgMjcuMDQyNjkyMyw5LjMwODIzMjU2IEMyOS4xMzc0NjE1LDkuMzA4MjMyNTYgMzAuNTEyMTUzOCwxMC4zNTQ1NTgxIDMwLjUxMjE1MzgsMTEuOTU2NzQ0MiBMMzAuNTEyMTUzOCwxNC4xNDc0ODg0IEMyOS40NjQ3NjkyLDEyLjg3MjI3OTEgMjcuNTk5MTE1NCwxMi4yMTgzMjU2IDI1LjUwNDM0NjEsMTIuMjE4MzI1NiBDMjIuOTg0MDc2OSwxMi4yMTgzMjU2IDIwLjAwNTU3NjksMTMuNTU4OTMwMiAyMC4wMDU1NzY5LDE3LjI1Mzc2NzQgQzIwLjAwNTU3NjksMjAuNzg1MTE2MyAyMi45ODQwNzY5LDIyLjQ4NTM5NTMgMjUuNTA0MzQ2MSwyMi40ODUzOTUzIEMyNy41NjYzODQ2LDIyLjQ4NTM5NTMgMjkuNDMyMDM4NCwyMS43MzMzNDg4IDMwLjUxMjE1MzgsMjAuNDU4MTM5NSBMMzAuNTEyMTUzOCwyMi4wOTMwMjMzIFogTTMwLjUxMjE1MzgsMTguMzAwMDkzIEMyOS44MjQ4MDc3LDE5LjIxNTYyNzkgMjguNTE1NTc2OSwxOS42NzMzOTUzIDI3LjE3MzYxNTQsMTkuNjczMzk1MyBDMjUuNTM3MDc2OSwxOS42NzMzOTUzIDI0LjE5NTExNTQsMTguODIzMjU1OCAyNC4xOTUxMTU0LDE3LjM1MTg2MDUgQzI0LjE5NTExNTQsMTUuODE1MDY5OCAyNS41MzcwNzY5LDE0Ljk2NDkzMDIgMjcuMTczNjE1NCwxNC45NjQ5MzAyIEMyOC41MTU1NzY5LDE0Ljk2NDkzMDIgMjkuODI0ODA3NywxNS40MjI2OTc3IDMwLjUxMjE1MzgsMTYuMzM4MjMyNiBMMzAuNTEyMTUzOCwxOC4zMDAwOTMgWiBNNDguNDkwMTkyMywyMi4wOTMwMjMzIEw1Mi42NDcsMjIuMDkzMDIzMyBMNTIuNjQ3LDEwLjk0MzExNjMgQzUyLjY0Nyw3Ljg2OTUzNDg4IDUwLjk3NzczMDcsNS45MDc2NzQ0MiA0Ny41MDgyNjkyLDUuOTA3Njc0NDIgQzQ0LjkyMjUzODQsNS45MDc2NzQ0MiA0Mi45OTE0MjMsNy4xNTAxODYwNSA0MS45NzY3NjkyLDguMzYgTDQxLjk3Njc2OTIsNi4zMDAwNDY1MSBMMzcuODE5OTYxNSw2LjMwMDA0NjUxIEwzNy44MTk5NjE1LDIyLjA5MzAyMzMgTDQxLjk3Njc2OTIsMjIuMDkzMDIzMyBMNDEuOTc2NzY5MiwxMS40NjYyNzkxIEM0Mi42NjQxMTUzLDEwLjUxODA0NjUgNDMuOTQwNjE1Myw5LjYwMjUxMTYzIDQ1LjU3NzE1MzgsOS42MDI1MTE2MyBDNDcuMzQ0NjE1Myw5LjYwMjUxMTYzIDQ4LjQ5MDE5MjMsMTAuMzU0NTU4MSA0OC40OTAxOTIzLDEyLjU0NTMwMjMgTDQ4LjQ5MDE5MjMsMjIuMDkzMDIzMyBaIE02Ni4wNDI3MzA3LDIyLjA5MzAyMzMgTDcxLjI0NjkyMywyMi4wOTMwMjMzIEw2NC43OTg5NjE1LDEzLjQ2MDgzNzIgTDcxLjA1MDUzODQsNi4zMDAwNDY1MSBMNjUuOTQ0NTM4NCw2LjMwMDA0NjUxIEw1OS45NTQ4MDc2LDEzLjMzMDA0NjUgTDU5Ljk1NDgwNzYsMC4yODM2NzQ0MTkgTDU1Ljc5Nzk5OTksMC4yODM2NzQ0MTkgTDU1Ljc5Nzk5OTksMjIuMDkzMDIzMyBMNTkuOTU0ODA3NiwyMi4wOTMwMjMzIEw1OS45NTQ4MDc2LDE4LjAzODUxMTYgTDYxLjg1MzE5MjIsMTYuMDExMjU1OCBMNjYuMDQyNzMwNywyMi4wOTMwMjMzIFogTTcwLjczMjA3NjgsMjAuMDMzMDY5OCBDNzIuNDAxMzQ2MSwyMS41Njk4NjA1IDc1LjA1MjUzODQsMjIuNDg1Mzk1MyA3Ny44MDE5MjMsMjIuNDg1Mzk1MyBDODIuMTg3ODQ2MSwyMi40ODUzOTUzIDg0LjY0MjY1MzgsMjAuMjk0NjUxMiA4NC42NDI2NTM4LDE3LjQxNzI1NTggQzg0LjY0MjY1MzgsMTMuNDkzNTM0OSA4MS4wMDk1Mzg0LDEyLjc3NDE4NiA3OC4yOTI4ODQ1LDEyLjI1MTAyMzMgQzc2LjUyNTQyMywxMS44OTEzNDg4IDc1LjI4MTY1MzgsMTEuNTMxNjc0NCA3NS4yODE2NTM4LDEwLjU1MDc0NDIgQzc1LjI4MTY1MzgsOS42MzUyMDkzIDc2LjI2MzU3NjgsOS4wNzkzNDg4NCA3Ny43NjkxOTIyLDkuMDc5MzQ4ODQgQzc5LjcwMDMwNzYsOS4wNzkzNDg4NCA4MS41MDA0OTk5LDkuODk2NzkwNyA4Mi40NDk2OTIyLDEwLjkxMDQxODYgTDg0LjExODk2MTUsOC4wNjU3MjA5MyBDODIuNTQ3ODg0NSw2LjgyMzIwOTMgODAuNDIwMzg0NSw1LjkwNzY3NDQyIDc3LjczNjQ2MTUsNS45MDc2NzQ0MiBDNzMuNTc5NjUzOCw1LjkwNzY3NDQyIDcxLjI1NTc2OTEsOC4yMjkyMDkzIDcxLjI1NTc2OTEsMTAuODc3NzIwOSBDNzEuMjU1NzY5MSwxNC42Mzc5NTM1IDc0Ljc1Nzk2MTUsMTUuMjkxOTA3IDc3LjQ3NDYxNTMsMTUuODE1MDY5OCBDNzkuMjc0ODA3NiwxNi4xNzQ3NDQyIDgwLjY0OTQ5OTksMTYuNTY3MTE2MyA4MC42NDk0OTk5LDE3LjY3ODgzNzIgQzgwLjY0OTQ5OTksMTguNjU5NzY3NCA3OS43OTg0OTk5LDE5LjI4MTAyMzMgNzcuOTk4MzA3NiwxOS4yODEwMjMzIEM3Ni4wMzQ0NjE1LDE5LjI4MTAyMzMgNzMuNjc3ODQ2MSwxOC4yMDIgNzIuNTMyMjY5MSwxNy4xMjI5NzY3IEw3MC43MzIwNzY4LDIwLjAzMzA2OTggWiBNOTcuNDQ5MjMwNywyMi4wOTMwMjMzIEwxMDEuNjA2MDM4LDIyLjA5MzAyMzMgTDEwMS42MDYwMzgsMTAuODc3NzIwOSBDMTAxLjYwNjAzOCw3LjgwNDEzOTUzIDk5LjkzNjc2OTEsNS45MDc2NzQ0MiA5Ni40NjczMDc2LDUuOTA3Njc0NDIgQzkzLjg4MTU3NjgsNS45MDc2NzQ0MiA5MS45MTc3MzA3LDcuMTUwMTg2MDUgOTAuOTAzMDc2OCw4LjM2IEw5MC45MDMwNzY4LDAuMjgzNjc0NDE5IEw4Ni43NDYyNjkxLDAuMjgzNjc0NDE5IEw4Ni43NDYyNjkxLDIyLjA5MzAyMzMgTDkwLjkwMzA3NjgsMjIuMDkzMDIzMyBMOTAuOTAzMDc2OCwxMS40NjYyNzkxIEM5MS42MjMxNTM3LDEwLjUxODA0NjUgOTIuODk5NjUzNyw5LjYwMjUxMTYzIDk0LjUwMzQ2MTQsOS42MDI1MTE2MyBDOTYuMzAzNjUzNyw5LjYwMjUxMTYzIDk3LjQ0OTIzMDcsMTAuMjg5MTYyOCA5Ny40NDkyMzA3LDEyLjQ3OTkwNyBMOTcuNDQ5MjMwNywyMi4wOTMwMjMzIFogTTExMi4wODg3MzEsMjIuNDg1Mzk1MyBDMTE3LjMyNTY1NCwyMi40ODUzOTUzIDEyMC40Njc4MDgsMTguNjkyNDY1MSAxMjAuNDY3ODA4LDE0LjE4MDE4NiBDMTIwLjQ2NzgwOCw5LjcwMDYwNDY1IDExNy4zMjU2NTQsNS45MDc2NzQ0MiAxMTIuMDg4NzMxLDUuOTA3Njc0NDIgQzEwNi44ODQ1MzgsNS45MDc2NzQ0MiAxMDMuNzQyMzg0LDkuNzAwNjA0NjUgMTAzLjc0MjM4NCwxNC4xODAxODYgQzEwMy43NDIzODQsMTguNjkyNDY1MSAxMDYuODg0NTM4LDIyLjQ4NTM5NTMgMTEyLjA4ODczMSwyMi40ODUzOTUzIEwxMTIuMDg4NzMxLDIyLjQ4NTM5NTMgWiBNMTEyLjA4ODczMSwxOC43OTA1NTgxIEMxMDkuNTAzLDE4Ljc5MDU1ODEgMTA4LjA2Mjg0NiwxNi42NjUyMDkzIDEwOC4wNjI4NDYsMTQuMTgwMTg2IEMxMDguMDYyODQ2LDExLjcyNzg2MDUgMTA5LjUwMyw5LjYwMjUxMTYzIDExMi4wODg3MzEsOS42MDI1MTE2MyBDMTE0LjY3NDQ2MSw5LjYwMjUxMTYzIDExNi4xNDczNDYsMTEuNzI3ODYwNSAxMTYuMTQ3MzQ2LDE0LjE4MDE4NiBDMTE2LjE0NzM0NiwxNi42NjUyMDkzIDExNC42NzQ0NjEsMTguNzkwNTU4MSAxMTIuMDg4NzMxLDE4Ljc5MDU1ODEgTDExMi4wODg3MzEsMTguNzkwNTU4MSBaIE0xMjYuNzI4MjMxLDI4LjEwOTM5NTMgTDEyNi43MjgyMzEsMjAuMDY1NzY3NCBDMTI4LjAwNDczMSwyMS43MDA2NTEyIDEyOS43Mzk0NjEsMjIuNDg1Mzk1MyAxMzEuNjA1MTE1LDIyLjQ4NTM5NTMgQzEzNS42NjM3MzEsMjIuNDg1Mzk1MyAxMzguNjA5NSwxOS40NDQ1MTE2IDEzOC42MDk1LDE0LjE4MDE4NiBDMTM4LjYwOTUsOC45MTU4NjA0NyAxMzUuNjYzNzMxLDUuOTA3Njc0NDIgMTMxLjYwNTExNSw1LjkwNzY3NDQyIEMxMjkuNjc0LDUuOTA3Njc0NDIgMTI3LjkzOTI2OSw2Ljc1NzgxMzk1IDEyNi43MjgyMzEsOC4yOTQ2MDQ2NSBMMTI2LjcyODIzMSw2LjMwMDA0NjUxIEwxMjIuNTcxNDIzLDYuMzAwMDQ2NTEgTDEyMi41NzE0MjMsMjguMTA5Mzk1MyBMMTI2LjcyODIzMSwyOC4xMDkzOTUzIFogTTEzNC4yODkwMzgsMTQuMTgwMTg2IEMxMzQuMjg5MDM4LDE2LjkyNjc5MDcgMTMyLjY4NTIzMSwxOC43OTA1NTgxIDEzMC4yOTU4ODQsMTguNzkwNTU4MSBDMTI4Ljk1MzkyMywxOC43OTA1NTgxIDEyNy40MTU1NzcsMTcuOTczMTE2MyAxMjYuNzI4MjMxLDE2Ljk5MjE4NiBMMTI2LjcyODIzMSwxMS40MDA4ODM3IEMxMjcuNDE1NTc3LDEwLjM4NzI1NTggMTI4Ljk1MzkyMyw5LjYwMjUxMTYzIDEzMC4yOTU4ODQsOS42MDI1MTE2MyBDMTMyLjY4NTIzMSw5LjYwMjUxMTYzIDEzNC4yODkwMzgsMTEuNDY2Mjc5MSAxMzQuMjg5MDM4LDE0LjE4MDE4NiBMMTM0LjI4OTAzOCwxNC4xODAxODYgWiBNMTQ0LjkwMjY1NCwyOC4xMDkzOTUzIEwxNDQuOTAyNjU0LDIwLjA2NTc2NzQgQzE0Ni4xNzkxNTQsMjEuNzAwNjUxMiAxNDcuOTEzODg0LDIyLjQ4NTM5NTMgMTQ5Ljc3OTUzOCwyMi40ODUzOTUzIEMxNTMuODM4MTU0LDIyLjQ4NTM5NTMgMTU2Ljc4MzkyMywxOS40NDQ1MTE2IDE1Ni43ODM5MjMsMTQuMTgwMTg2IEMxNTYuNzgzOTIzLDguOTE1ODYwNDcgMTUzLjgzODE1NCw1LjkwNzY3NDQyIDE0OS43Nzk1MzgsNS45MDc2NzQ0MiBDMTQ3Ljg0ODQyMyw1LjkwNzY3NDQyIDE0Ni4xMTM2OTIsNi43NTc4MTM5NSAxNDQuOTAyNjU0LDguMjk0NjA0NjUgTDE0NC45MDI2NTQsNi4zMDAwNDY1MSBMMTQwLjc0NTg0Niw2LjMwMDA0NjUxIEwxNDAuNzQ1ODQ2LDI4LjEwOTM5NTMgTDE0NC45MDI2NTQsMjguMTA5Mzk1MyBaIE0xNTIuNDYzNDYxLDE0LjE4MDE4NiBDMTUyLjQ2MzQ2MSwxNi45MjY3OTA3IDE1MC44NTk2NTQsMTguNzkwNTU4MSAxNDguNDcwMzA4LDE4Ljc5MDU1ODEgQzE0Ny4xMjgzNDYsMTguNzkwNTU4MSAxNDUuNTksMTcuOTczMTE2MyAxNDQuOTAyNjU0LDE2Ljk5MjE4NiBMMTQ0LjkwMjY1NCwxMS40MDA4ODM3IEMxNDUuNTksMTAuMzg3MjU1OCAxNDcuMTI4MzQ2LDkuNjAyNTExNjMgMTQ4LjQ3MDMwOCw5LjYwMjUxMTYzIEMxNTAuODU5NjU0LDkuNjAyNTExNjMgMTUyLjQ2MzQ2MSwxMS40NjYyNzkxIDE1Mi40NjM0NjEsMTQuMTgwMTg2IEwxNTIuNDYzNDYxLDE0LjE4MDE4NiBaIE0xNTcuOTA1NjE1LDE0LjE4MDE4NiBDMTU3LjkwNTYxNSwxOS4yNDgzMjU2IDE2MS41Mzg3MzEsMjIuNDg1Mzk1MyAxNjYuMzUwMTU0LDIyLjQ4NTM5NTMgQzE2OC44MDQ5NjEsMjIuNDg1Mzk1MyAxNzEuMjkyNSwyMS43MzMzNDg4IDE3Mi44NjM1NzcsMjAuMjk0NjUxMiBMMTcxLjAzMDY1NCwxNy42MTM0NDE5IEMxNzAuMDE2LDE4LjU5NDM3MjEgMTY4LjI4MTI2OSwxOS4xODI5MzAyIDE2Ni44MDgzODQsMTkuMTgyOTMwMiBDMTY0LjEyNDQ2MSwxOS4xODI5MzAyIDE2Mi41MjA2NTQsMTcuNTE1MzQ4OCAxNjIuMjU4ODA4LDE1LjUyMDc5MDcgTDE3NC4wMDkxNTQsMTUuNTIwNzkwNyBMMTc0LjAwOTE1NCwxNC42MDUyNTU4IEMxNzQuMDA5MTU0LDkuNDM5MDIzMjYgMTcwLjgwMTUzOCw1LjkwNzY3NDQyIDE2Ni4wODgzMDgsNS45MDc2NzQ0MiBDMTYxLjI3Njg4NCw1LjkwNzY3NDQyIDE1Ny45MDU2MTUsOS42MDI1MTE2MyAxNTcuOTA1NjE1LDE0LjE4MDE4NiBMMTU3LjkwNTYxNSwxNC4xODAxODYgWiBNMTY2LjA4ODMwOCw5LjIxMDEzOTUzIEMxNjguODM3NjkyLDkuMjEwMTM5NTMgMTY5Ljg4NTA3NywxMS4yMDQ2OTc3IDE2OS45ODMyNjksMTIuNzA4NzkwNyBMMTYyLjE5MzM0NiwxMi43MDg3OTA3IEMxNjIuMzg5NzMxLDExLjEzOTMwMjMgMTYzLjUwMjU3Nyw5LjIxMDEzOTUzIDE2Ni4wODgzMDgsOS4yMTAxMzk1MyBMMTY2LjA4ODMwOCw5LjIxMDEzOTUzIFogTTE3Ni4wNDczMDcsMjIuMDkzMDIzMyBMMTgwLjIwNDExNSwyMi4wOTMwMjMzIEwxODAuMjA0MTE1LDExLjY2MjQ2NTEgQzE4MC44OTE0NjEsMTAuNjQ4ODM3MiAxODIuNzI0Mzg0LDkuODY0MDkzMDIgMTg0LjA5OTA3Nyw5Ljg2NDA5MzAyIEMxODQuNTU3MzA3LDkuODY0MDkzMDIgMTg0Ljk1MDA3Nyw5LjkyOTQ4ODM3IDE4NS4yNDQ2NTQsOS45OTQ4ODM3MiBMMTg1LjI0NDY1NCw1Ljk0MDM3MjA5IEMxODMuMjgwODA3LDUuOTQwMzcyMDkgMTgxLjMxNjk2MSw3LjA1MjA5MzAyIDE4MC4yMDQxMTUsOC40NTgwOTMwMiBMMTgwLjIwNDExNSw2LjMwMDA0NjUxIEwxNzYuMDQ3MzA3LDYuMzAwMDQ2NTEgTDE3Ni4wNDczMDcsMjIuMDkzMDIzMyBaIiBpZD0iQmFua3Nob3BwZXIiIGZpbGw9IiNGRkZGRkYiPjwvcGF0aD4KICAgICAgICAgICAgICAgICAgICAgICAgICAgIDxwYXRoIGQ9Ik0xODMuNzY5MTE1LDE5LjgwNDE4NiBDMTgzLjc2OTExNSwyMS4yNDI4ODM3IDE4NC45ODAxNTQsMjIuNDUyNjk3NyAxODYuNDIwMzA4LDIyLjQ1MjY5NzcgQzE4Ny44NjA0NjIsMjIuNDUyNjk3NyAxODkuMDcxNSwyMS4yNDI4ODM3IDE4OS4wNzE1LDE5LjgwNDE4NiBDMTg5LjA3MTUsMTguMzY1NDg4NCAxODcuODYwNDYyLDE3LjE1NTY3NDQgMTg2LjQyMDMwOCwxNy4xNTU2NzQ0IEMxODQuOTgwMTU0LDE3LjE1NTY3NDQgMTgzLjc2OTExNSwxOC4zNjU0ODg0IDE4My43NjkxMTUsMTkuODA0MTg2IEwxODMuNzY5MTE1LDE5LjgwNDE4NiBaIE0xOTEuNjk4ODA4LDIyLjA5MzAyMzMgTDE5NS44NTU2MTUsMjIuMDkzMDIzMyBMMTk1Ljg1NTYxNSwyMC4wNjU3Njc0IEMxOTcuMDk5Mzg1LDIxLjYzNTI1NTggMTk4LjgzNDExNSwyMi40ODUzOTUzIDIwMC43MzI1LDIyLjQ4NTM5NTMgQzIwNC43MjU2NTQsMjIuNDg1Mzk1MyAyMDcuNzM2ODg1LDE5LjQ3NzIwOTMgMjA3LjczNjg4NSwxNC4yMTI4ODM3IEMyMDcuNzM2ODg1LDkuMDQ2NjUxMTYgMjA0Ljc1ODM4NSw1LjkwNzY3NDQyIDIwMC43MzI1LDUuOTA3Njc0NDIgQzE5OC44NjY4NDYsNS45MDc2NzQ0MiAxOTcuMDk5Mzg1LDYuNzI1MTE2MjggMTk1Ljg1NTYxNSw4LjMyNzMwMjMzIEwxOTUuODU1NjE1LDAuMjgzNjc0NDE5IEwxOTEuNjk4ODA4LDAuMjgzNjc0NDE5IEwxOTEuNjk4ODA4LDIyLjA5MzAyMzMgWiBNMTk1Ljg1NTYxNSwxNy4wMjQ4ODM3IEwxOTUuODU1NjE1LDExLjQzMzU4MTQgQzE5Ni41NDI5NjIsMTAuMzg3MjU1OCAxOTguMDgxMzA4LDkuNjAyNTExNjMgMTk5LjQyMzI2OSw5LjYwMjUxMTYzIEMyMDEuODQ1MzQ2LDkuNjAyNTExNjMgMjAzLjQ0OTE1NCwxMS40NjYyNzkxIDIwMy40NDkxNTQsMTQuMjEyODgzNyBDMjAzLjQ0OTE1NCwxNi45NTk0ODg0IDIwMS44NDUzNDYsMTguNzkwNTU4MSAxOTkuNDIzMjY5LDE4Ljc5MDU1ODEgQzE5OC4wODEzMDgsMTguNzkwNTU4MSAxOTYuNTQyOTYyLDE4LjAzODUxMTYgMTk1Ljg1NTYxNSwxNy4wMjQ4ODM3IEwxOTUuODU1NjE1LDE3LjAyNDg4MzcgWiBNMjA4Ljg5MTMwOCwxNC4xODAxODYgQzIwOC44OTEzMDgsMTkuMjQ4MzI1NiAyMTIuNTI0NDIzLDIyLjQ4NTM5NTMgMjE3LjMzNTg0NiwyMi40ODUzOTUzIEMyMTkuNzkwNjU0LDIyLjQ4NTM5NTMgMjIyLjI3ODE5MiwyMS43MzMzNDg4IDIyMy44NDkyNjksMjAuMjk0NjUxMiBMMjIyLjAxNjM0NiwxNy42MTM0NDE5IEMyMjEuMDAxNjkyLDE4LjU5NDM3MjEgMjE5LjI2Njk2MSwxOS4xODI5MzAyIDIxNy43OTQwNzcsMTkuMTgyOTMwMiBDMjE1LjExMDE1NCwxOS4xODI5MzAyIDIxMy41MDYzNDYsMTcuNTE1MzQ4OCAyMTMuMjQ0NSwxNS41MjA3OTA3IEwyMjQuOTk0ODQ2LDE1LjUyMDc5MDcgTDIyNC45OTQ4NDYsMTQuNjA1MjU1OCBDMjI0Ljk5NDg0Niw5LjQzOTAyMzI2IDIyMS43ODcyMzEsNS45MDc2NzQ0MiAyMTcuMDc0LDUuOTA3Njc0NDIgQzIxMi4yNjI1NzcsNS45MDc2NzQ0MiAyMDguODkxMzA4LDkuNjAyNTExNjMgMjA4Ljg5MTMwOCwxNC4xODAxODYgTDIwOC44OTEzMDgsMTQuMTgwMTg2IFogTTIxNy4wNzQsOS4yMTAxMzk1MyBDMjE5LjgyMzM4NSw5LjIxMDEzOTUzIDIyMC44NzA3NjksMTEuMjA0Njk3NyAyMjAuOTY4OTYxLDEyLjcwODc5MDcgTDIxMy4xNzkwMzgsMTIuNzA4NzkwNyBDMjEzLjM3NTQyMywxMS4xMzkzMDIzIDIxNC40ODgyNjksOS4yMTAxMzk1MyAyMTcuMDc0LDkuMjEwMTM5NTMgTDIxNy4wNzQsOS4yMTAxMzk1MyBaIiBpZD0iLmJlIiBmaWxsPSIjMDA5NEY1Ij48L3BhdGg+CiAgICAgICAgICAgICAgICAgICAgICAgIDwvZz4KICAgICAgICAgICAgICAgICAgICA8L2c+CiAgICAgICAgICAgICAgICA8L2c+CiAgICAgICAgICAgIDwvZz4KICAgICAgICA8L2c+CiAgICA8L2c+Cjwvc3ZnPg==';

	public function __construct($post = null)
	{
		global $wpdb;

		$this->current_date = explode('-', date('Y-n-d'));
		$this->rpp = $_POST['rpp'] ?? 10;
		$this->cp = $_POST['cp'] ?? 1;
		$this->wpdb = $wpdb;
		$this->post = $post;
		$this->tbl_name = $this->wpdb->prefix . $this->tbl_name;
		$this->plugin_dir = plugin_dir_path(__DIR__);
		$this->providers_tbl = $this->wpdb->prefix . 'broker_providers';
		$this->imagick_loaded = extension_loaded('imagick');
	}

	/**
	 * The final function
	 */
	public function submit(): string
	{
		$brokers_ids = $this->validate_ids();
		if( !empty($brokers_ids) ){
			$this->validate_fields();
		}
		if(!empty($this->db_submission_data)){

			$this->wpdb->insert($this->tbl_name, $this->db_submission_data);
			$this->id = $this->wpdb->insert_id;

			if($this->id > 0){
				$this->counter++;

				foreach($brokers_ids as $id){
					$this->wpdb->insert(
						$this->wpdb->prefix . 'broker_provider_submission_options', [
						'broker_providers_submission_id' => $this->id,
						'broker_provider_id' => $id
					]);
					$insert_id = $this->wpdb->insert_id;
					if($insert_id > 0) $this->counter++;
				}
			}
		}

		if( $this->counter > 1 ){

			return $this->hash;
		}

		return 'error';
	}

	/**
	 * Adapt the submitting data for the output
	 *
	 * @param array $tmp
	 */
	public function client_data_sanitized($tmp = []): void{

		$this->client_data_sanitized[0]['title'] = __( 'Aanhef' , $this->textdomain );
		$this->client_data_sanitized[0]['value'] = $this->db_submission_data['honorific'];

		if(!empty($this->db_submission_data['fname'])){

			$this->client_data_sanitized[1]['title'] = __('Voornaam', $this->textdomain);
			$this->client_data_sanitized[1]['value'] = stripslashes($this->db_submission_data['fname']);
		}

		$this->client_data_sanitized[2]['title'] = __('Achternaam', $this->textdomain);
		$this->client_data_sanitized[2]['value'] = stripslashes($this->db_submission_data['lname']);

		$this->client_data_sanitized[3]['title'] = __('E-mailadres', $this->textdomain);
		$this->client_data_sanitized[3]['value'] = $this->db_submission_data['email'];

		if(!empty($this->db_submission_data['tel'])){

			$this->client_data_sanitized[4]['title'] = __('Telefoonnummer', $this->textdomain);
			$this->client_data_sanitized[4]['value'] = stripslashes($this->db_submission_data['tel']);
		}

		/**
		 * Street address
		 */
		if(!empty($this->db_submission_data['street'])){
			$tmp['title'] = __('Straat', $this->textdomain);
			$tmp['value'] = stripslashes($this->db_submission_data['street']);
		}

		if(!empty($this->db_submission_data['building_number'])){
			$tmp['title'] .= ' &amp; ' . __('Huisnummer', $this->textdomain);
			$tmp['value'] .=  ' ' . stripslashes($this->db_submission_data['building_number']);
		}

		if(!empty($tmp)){
			$this->client_data_sanitized[5]['title'] = $tmp['title'];
			$this->client_data_sanitized[5]['value'] = $tmp['value'];
			$tmp = [];
		}

		/**
		 * Postcode & city
		 */
		if(!empty($this->db_submission_data['zipcode']) ){
			$tmp['title'] = __('Postcode', $this->textdomain);
			$tmp['value'] = stripslashes($this->db_submission_data['zipcode']);
		}

		if(!empty($this->db_submission_data['city']) ){
			$tmp['title'] .= ' &amp; ' . __('Woonplaats', $this->textdomain);
			$tmp['value'] .=  ' ' . stripslashes($this->db_submission_data['city']);
		}

		if(!empty($tmp)){
			$this->client_data_sanitized[6]['title'] = $tmp['title'];
			$this->client_data_sanitized[6]['value'] = $tmp['value'];
		}

		if(!empty($this->db_submission_data['accessibility'])){
			$this->client_data_sanitized[7]['title'] = __('Het beste bereikbaar op', $this->textdomain);
			$this->client_data_sanitized[7]['value'] = stripslashes($this->db_submission_data['accessibility']);
		}

		if(!empty($this->db_submission_data['comments'])){
			$this->client_data_sanitized[8]['title'] = __('Overige opmerkingen', $this->textdomain);
			$this->client_data_sanitized[8]['value'] = stripslashes($this->db_submission_data['comments']);
		}

		$this->client_data_sanitized[9]['title'] = __( 'Beleggingsvorm' , $this->textdomain );
		$this->client_data_sanitized[9]['value'] = $this->db_submission_data['honorific_type'];
	}

	/**
	 * Emulate submitting form based on data retrieved from the database and send them to the clients and providers
	 *
	 * @param $hash
	 *
	 * @return bool
	 */
	public function resend($hash): bool
	{
		$query = "SELECT * FROM `{$this->wpdb->prefix}broker_providers_submissions` WHERE `hash`='{$hash}' LIMIT 1";
		$this->db_submission_data = $this->wpdb->get_results($query, ARRAY_A)[0];

		if( empty($this->db_submission_data['email']) ) return false;

		if($this->mail()) {
			$this->wpdb->query("UPDATE `{$this->wpdb->prefix}broker_providers_submissions`
										SET `{$this->wpdb->prefix}broker_providers_submissions`.`mailed`=1
										WHERE `id`=" . (int)$this->db_submission_data['id']);
			@unlink($this->attachment_path);
			return true;
		}

		return false;
	}

	/**
	 * Leaving only 3 or less id's if user modified form in hacky way
	 *
	 * @return array
	 */
	private function validate_ids(): array
	{
		if( isset($this->post["broker_provider_ids"]) ){
			$broker_provider_ids = array_filter(array_unique($this->post["broker_provider_ids"]));
			
			$sliced = array_slice($broker_provider_ids, 0, self::BR_LIMIT);
			foreach($sliced as $key => $id ){
				if( !BRProvider::by_id($id) ){
					unset($sliced[$key]);
				}
			}
			return $sliced;
		}

		return [];
	}

	/**
	 * Validate if fields correspond with DB's ones
	 */
	private function validate_fields(): void
	{
		$this->get_db_field_names($this->tbl_name);

		unset($this->post["broker_provider_ids"]);
		$this->post = array_filter($this->post);

		if( !empty($this->post) ){

			foreach( $this->post as $key => $value ){

				if(in_array($key, $this->db_broker_field_names)){
					switch( $key )
					{
						case 'zipcode': $this->db_submission_data[$key] = preg_replace('/[^0-9A-Z\-]/', '', strtoupper($value)); break;
						default: $this->db_submission_data[$key] = trim($value);
					}

				}

				$this->db_submission_data['ip']   = $_SERVER["REMOTE_ADDR"];
				$this->db_submission_data['hash'] = $this->hash;
			}
		}
	}

	/**
	 * Getting names of the field from the table
	 *
	 * @param $db_name
	 */
	private function get_db_field_names($tbl_name): void
	{
		foreach($this->wpdb->get_results( "SHOW COLUMNS FROM " . $tbl_name, 'ARRAY_A' ) as $value){
			$this->db_broker_field_names[] = $value["Field"];
		}
	}

	/**
	 * Composing and sending email to the client/provider(s)
	 *
	 * @return bool
	 */
	private function mail(): bool
	{
		$this->providers = $this->db_get($this->db_submission_data['id']);
		$this->client_data_sanitized();

		$counter = count($this->providers);
		$headers = ['Content-Type: text/html; charset=UTF-8'];
		$subject = __('Wij hebben een potentiele klant voor jullie', $this->textdomain );
		$this->attachment_path = $this->genpdf();
		$admin_mailed = false;

		// Mail provider
		foreach ($this->providers as $k => $provider){

			$message = '';
			include plugin_dir_path( dirname(__FILE__) ) . 'tpl/provider_submission_provider_template.php';

			//If admin is not provider, send each provider an email
			if ( false === strpos($provider['provider_email'], '@bankshopper.be') && false === strpos($provider['provider_email'], '@comparebanque.be') ) {
				$provider_mailed = wp_mail($provider['provider_email'], $subject, $message, $headers, $this->attachment_path);
			} else {
				// if admin is provider, email admin only once
				// NOTE: will still try to send multiple if wp_mail() is not working (e.g. on localhost)
				if ( $admin_mailed ) {
					//do nothing; just set $provider_mailed true to continue flow
					$provider_mailed = true;
				} else {
					//mail once; set $provider_mailed to continue flow, set $admin_mailed to prevent further mailing to admin
					$provider_mailed = wp_mail($provider['provider_email'], $subject, $message, $headers, $this->attachment_path);
					$admin_mailed = $provider_mailed;
				}
			}

			$counter--;
		}
		
		if( $counter === 0) {
			// mail Bankshopper, regardless of admin/provider
			wp_mail('informatiepakket@bankshopper.be', $subject, $message, $headers, $this->attachment_path);

			// mail client
			$subject = __('Bedankt voor je aanvraag', $this->textdomain );

			$message = '';
			include plugin_dir_path( dirname(__FILE__) ) . 'tpl/provider_submission_client_template.php';

			return $this->attachment_path ? wp_mail($this->db_submission_data['email'], $subject, $message, $headers, $this->attachment_path) : false;
		}

		return false;
	}

	/**
	 * Creating PDF attachment
	 *
	 * @param $arr
	 *
	 * @return string
	 */
	private function genpdf(): string
	{
		$pdfTpl = '';
		$path = '/tmp/' . $this->db_submission_data['hash'] . '.pdf';

		require $this->plugin_dir . 'vendor/autoload.php';
		include $this->plugin_dir . 'tpl/provider_submission_pdf_template.php';

		$dompdf = new Dompdf();
		$dompdf->loadHtml($pdfTpl);
		$dompdf->setPaper('A4', 'portrait');
		$dompdf->render();

		$pdf_gen = $dompdf->output();

		return file_put_contents($path, $pdf_gen) ? $path : null;
	}

	/**
	 * Return Array of provider's data
	 *
	 * @param null $id
	 *
	 * @return array
	 */
	public function db_get( $id = null ): array
	{
		if( $id ) $this->id = $id;
		$lang = ICL_LANGUAGE_CODE;

		$querystr = "
    SELECT 
        {$this->providers_tbl}.id as provider_id,
        {$this->providers_tbl}.name as provider_name,
        {$this->providers_tbl}.logo_url as provider_logo_url,
        {$this->providers_tbl}.email as provider_email,
        {$this->providers_tbl}.description_{$lang} as provider_description
    FROM {$this->wpdb->prefix}broker_provider_submission_options
        INNER JOIN {$this->wpdb->prefix}broker_providers_submissions ON {$this->wpdb->prefix}broker_providers_submissions.id = {$this->wpdb->prefix}broker_provider_submission_options.broker_providers_submission_id  
        INNER JOIN {$this->providers_tbl} ON {$this->providers_tbl}.id = {$this->wpdb->prefix}broker_provider_submission_options.broker_provider_id
    WHERE
        {$this->wpdb->prefix}broker_providers_submissions.id = '{$this->id}'
    ORDER BY 
        {$this->wpdb->prefix}broker_providers_submissions.id DESC, provider_name";

		return $this->wpdb->get_results($querystr, ARRAY_A);
	}

	/**
	 * Return the results of search from backend
	 *
	 * @param int $limit
	 *
	 * @return array
	 */
	public function db_get_list( $limit = 200 ): array
	{
		$result = [];

		$where = 'WHERE ';
		$tbl = $this->wpdb->prefix . "broker_providers_submissions.";


		if( isset($_POST['where']) ){

			if( in_array($_POST['where'], ['fname', 'lname', 'city', 'zipcode', 'street', 'email', 'tel']) ){

				if( $_POST['where'] === 'tel' ) $_POST['string'] = preg_replace('/[^0-9]/', '%', $_POST['string']);

				$where .= "{$tbl}{$_POST['where']} like '%" . str_replace(' ', '%', trim($_POST['string'])) . "%'";
			}

			if( $_POST['where'] == 'date_submitted_date' ){
				$where .= "DATE({$tbl}date_submitted) = '" . $_POST['string'] . "'";
			}

			if( $_POST['where'] == 'date_submitted' ){

				switch($_POST['string']){
					case 'today': $where .= "DATE({$tbl}date_submitted) = '" . date('Y-m-d') . "'"; break;
					case 'h24': $where .= "{$tbl}date_submitted > DATE_ADD(NOW(), INTERVAL -24 HOUR)"; break;
					case 'week': $where .= "{$tbl}date_submitted > DATE_ADD(NOW(), INTERVAL -7 DAY)"; break;
					case 'month': $where .= "{$tbl}date_submitted > DATE_ADD(NOW(), INTERVAL -1 MONTH)"; break;
					case 'year': $where .= "{$tbl}date_submitted > DATE_ADD(NOW(), INTERVAL -1 YEAR)"; break;
				}
			}

			if( $_POST['where'] == 'provider_id' ){
				$where .= "{$this->wpdb->prefix}broker_providers.id = " . $_POST['string'];
			}
		}

		/**
		 * @Use 'provider_' prefix for field aliases to filter (group) them in final array on return
		 */
		$querystr = "
    SELECT
        {$this->wpdb->prefix}broker_providers_submissions.*,
        {$this->providers_tbl}.id as provider_id,
        {$this->providers_tbl}.name as provider_name,
        {$this->providers_tbl}.logo_url as provider_logo_url,
        {$this->providers_tbl}.email as provider_email
    FROM {$this->wpdb->prefix}broker_provider_submission_options
        INNER JOIN {$this->wpdb->prefix}broker_providers_submissions ON {$this->wpdb->prefix}broker_providers_submissions.id = {$this->wpdb->prefix}broker_provider_submission_options.broker_providers_submission_id  
        INNER JOIN {$this->providers_tbl} ON {$this->providers_tbl}.id = {$this->wpdb->prefix}broker_provider_submission_options.broker_provider_id
    {$where}
    ORDER BY 
        {$this->wpdb->prefix}broker_providers_submissions.id DESC";

		$getResult = $this->wpdb->get_results($querystr, ARRAY_A);
		$c = count($getResult);

		if( $c > 0 ){
			foreach ($this->wpdb->get_results($querystr, ARRAY_A) as $row){

				foreach ($row as $field => $value){

					if( preg_match('/^provider_/', $field)  ){
						$result[$row['id']]['providers'][$row['provider_id']][$field] = $value;
					} else $result[$row['id']][$field] = $value;
				}
			}
		}

		$this->records_found = count($result);
		$this->total_pages = ceil($this->records_found/$this->rpp);

		return array_slice($result, ($this->cp*$this->rpp)-$this->rpp, (int)$this->rpp, true);
	}

	/**
	 * Format date depends on language
	 *
	 * @param string $lang
	 *
	 * @return string
	 */
	public function get_date($lang = 'nl')
	{
		$month = [];
		$month['fr'] = ["janvier", "février", "mars", "avril", "mai", "juin", "juillet", "août", "septembre", "octobre", "novembre", "décembre"];
		$month['nl'] = ["januari", "februari", "maart", "april", "mei", "juni", "juli", "augustus", "september", "oktober", "november", "december"];

		$current_month = (int)$this->current_date[1] - 1;

		return $this->current_date[2] . ' ' . $month[$lang][$current_month] . ' ' . $this->current_date[0];
	}

	/**
	 * Create thumbnails of image (if it is not exists) and return the URL of src
	 *
	 * @param $imagePath
	 * @param $imageUrl
	 * @param int $w
	 * @param int $h
	 *
	 * @return string
	 * @throws ImagickException
	 */
	public function thumbnailImg( $imagePath, $imageUrl, $w = 134, $h = 38 )
	{
		if ($this->imagick_loaded){

			$ext = "-thumb_{$w}x{$h}.png";
			$thumb_path = preg_replace('/\\.[^.\\s]{3,4}$/', '', $imagePath).$ext;
			$thumb_url = preg_replace('/\\.[^.\\s]{3,4}$/', '', $imageUrl).$ext;

			if(file_exists($thumb_path) ){
				return $thumb_url;
			}else{
				$im = new \Imagick(realpath($imagePath));
				$profiles = $im->getImageProfiles("icc", true);
				$im->setImageFormat( "png" );
				$im->thumbnailImage($w, $h, true);
				$im->writeImage($thumb_path);
				$im->stripImage();

				if(!empty($profiles))
					$im->profileImage("icc", $profiles['icc']);

				if($im->writeImage($thumb_path) === true) {
					return $thumb_url;
				}
			}
		}

		return $imageUrl;
	}
}
