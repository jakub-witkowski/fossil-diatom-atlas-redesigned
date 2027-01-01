import { Controller } from '@hotwired/stimulus';

export default class extends Controller {
    connect() {

        $(document).ready(function() {

            $("#select").on('click', function() {
                // var $selectedSite = $(this).attr('id');
                var $selectedSite = $("#select-site-dropdown option:selected").text();
                var $url = '/site/' + $selectedSite.substring(4);

                $.ajax({
                    url:    $url,
                    type:   'GET',
                    async: true,

                    success: function(data) {
                        $('#lower-panel').html(data);
                    },

                    error: function(xhr, textStatus, errorThrown) {
                        alert('Ajax request failed.');
                    }
                })

                return false;
            })

         });

    }
}
