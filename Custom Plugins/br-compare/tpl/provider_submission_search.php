<style>
    span.honorific{
        font-size: x-small;
        margin-right: .125rem;
    }
    span.lname{
        text-transform: uppercase;
    }
    span.time_submitted, span.accessibility, span.address{
        display: block;
        font-size: x-small;
    }
    span.time_submitted, span.address{
        padding-top: .25rem;
        line-height: 1.1;
    }

    #search-status{
        font-size: larger;
        padding-left: 1rem;
        color: green;
        font-weight: bold;
    }

    .pagination ul {
        list-style-type: none;
        margin: 0;
        padding: 0;
        overflow: hidden;
        text-align: center;
    }
    .pagination li {
        display: block;
        float: left;
        margin-left: .25rem;
        margin-right: .25rem;
        color: #555;
        text-align: center;
        padding: 1rem;
        border-radius: .5rem;
    }
    .pagination li.active {
        background-color: rgba(85,85,85, .25);
        cursor: auto;
    }
    .pagination li:not(.active):hover {
        cursor: pointer;
        background-color: #555;
        color: ghostwhite;
    }

    .wp-list-table .br-delete:hover{
        color: maroon;
        transition: ease-in;
        cursor: pointer;
    }

    #br-tbl tbody tr:hover{
        background: rgba(128,128,128,.1);
    }
    #br-tbl tr .br-resend{
        display: none;
        float: right;
        background-color: rgba(227,227,227,1);
        border-radius: 2px;
        border: 1px solid darkgrey;
    }
    #br-tbl tr:hover .br-resend{
        display: block;
    }

    #br-tbl tr .br-resend:hover{
        filter: invert(100%);
        transition: ease;
        cursor: pointer;
    }

    #br-tbl td.comments{
        font-size: x-small;
    }

    .broker-badge, #br-tbl tr .br-resend{
        margin-right: .5rem;
        padding: 2px 6px;
        background-color: rgba(227,227,227,1);
        border-radius: 2px;
        border: 1px solid darkgrey ;
    }
</style>
<div class="container">
    <div class="row">
        <div class="col-md-6">
            <div class="submissions">
                <form id="brokersSubmissionsSearch">
                    <input type="hidden" name="cp" value="1">
                    <div style="border: 1px rgba(35,40,45,.5) solid; margin-bottom: .5rem; padding: .5rem; background: rgba(35,40,45,.125) ">
                        <select name="where" id="bs-fields-selector">
                            <option disabled selected>Select search field:</option>
                            <option value="date_submitted" data-target="#broker_providers_period_selector" selected>Period</option>
                            <option value="date_submitted_date" data-target="#broker_providers_date_input">Date</option>
                            <option disabled>---</option>
                            <option value="fname" data-target="#broker_providers_search_string">Voornaam</option>
                            <option value="lname" data-target="#broker_providers_search_string">Achternaam</option>
                            <option value="email" data-target="#broker_providers_search_string">E-mailadres</option>
                            <option value="zipcode" data-target="#broker_providers_search_string">Postcode</option>
                            <option value="city" data-target="#broker_providers_search_string">Woonplaats</option>
                            <option value="street" data-target="#broker_providers_search_string">Straat</option>
                            <option value="tel" data-target="#broker_providers_search_string">Telefoonnummer</option>
                            <option disabled>---</option>
                            <option value="provider_id" data-target="#broker_providers_selector">Broker</option>
                        </select>
                        <input type="text" class="target" id="broker_providers_search_string" style="display: none"/>
                        <input type="date" class="target" id="broker_providers_date_input" style="display: none"/>
						<?php
						$broker_providers_list = null;
						foreach( BRProvider::all() as $provider ){
							$broker_providers_list .= "			<option value='{$provider->id}'>{$provider->name}</option>" . PHP_EOL;
						}
						?>
                        <select class="target" id="broker_providers_selector" style="display: none">
							<?=$broker_providers_list?>
                        </select>
                        <select class="target" name="string" id="broker_providers_period_selector">
                            <option value="today">Today</option>
                            <option value="h24">Last 24 hours</option>
                            <option value="week" selected>Week</option>
                            <option value="month">Month</option>
                            <option value="year">Year</option>
                        </select>
                        <div style="display: inline-block; float: right;">
                            <label for="rpp">rows per page:</label>
                            <select name="rpp" id="rpp">
                                <option>10</option>
                                <option selected>25</option>
                                <option>50</option>
                                <option>100</option>
                                <option>250</option>
                            </select>
                        </div>
                        <input id="doSearchBtn" type="submit" value="Search" />
                        <span id="search-status"></span>
                    </div>
                    <div id="resp"></div>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
    jQuery(document).ready(function($) {

        let qs_prefix = 'action=br_action&method=render&hash=<?php echo wp_create_nonce( NONCE_SPECIAL_STRING ); ?>&',
            qs = qs_prefix + "where=" + $('#bs-fields-selector').val() + "&string=" + $('.target:visible').val() + "&cp=1&rpp=" + $('#rpp').val(),
            ajaxUrl = '<?=admin_url( 'admin-ajax.php' )?>';

        function render(data) {
            $.post(
                ajaxUrl,
                data,
                function(response) {
                    $("#resp").html(response);
                    let found_result =
                        $(".wp-list-table").data("found") != undefined
                            ? " (" + $(".wp-list-table").data("found") + " records found)"
                            : null;
                    $("#search-status").html(found_result);
                },
                "html"
            );
        }

        render(qs);

        $(document).on("click", "ul.pagination li[page]", function() {
            render($("#pagination-current-query").val() + $(this).attr("page"));
        });

        $("#resp").on("click", ".br-action", function() {
            let method = $(this).data("action"),
                row = $(this).closest("tr"),
                id = row.data("id"),
                uid = row.data("hash"),
                lang = row.data("lang");

            $.post(
                ajaxUrl,
                { action: 'br_action', id: id, uid: uid, lang: lang, method: method, hash: '<?php echo wp_create_nonce( NONCE_SPECIAL_STRING ); ?>' },
                function(resp) {
                    if (resp === "send")
                        alert(
                            "Email has been successfully resend to the client: " +
                            row.find("td > email").text()
                        );
                    if (resp === "delete") row.remove();
                    if (resp === 'error') alert("The action couldn't be performed");
                },
                "text"
            );
        });

        $(document).on("change", "#bs-fields-selector", function() {
            var target = $("option:selected", this).data("target");
            $(".target")
                .attr("name", "")
                .hide();
            $(target)
                .attr("name", "string")
                .show();
            $("#doSearchBtn").show();
        });

        $(document).on("submit", "#brokersSubmissionsSearch", function(e) {
            e.preventDefault();

            if ($("[name='string']").val() == "") {
                alert("Please enter search term");
                return false;
            }

            render(qs_prefix+$(this).serialize());
            return false;
        });
    });
</script>