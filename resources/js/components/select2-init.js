// resources/js/components/select2-init.js

$(document).ready(function() {
    $('.select2-custom').each(function() {
        var $select = $(this);
        var placeholder = $select.find('option:first').text();
        var searchable = $select.data('searchable') !== false;
        
        $select.select2({
            placeholder: placeholder,
            allowClear: true,
            width: '100%',
            dropdownParent: $select.parent(),
            language: {
                noResults: function() {
                    return 'Data tidak ditemukan';
                }
            },
            matcher: function(params, data) {
                if (!searchable) return data;
                if (!params.term) return data;
                
                var searchTerm = params.term.toLowerCase();
                var text = data.text.toLowerCase();
                
                if (text.indexOf(searchTerm) !== -1) {
                    return data;
                }
                return null;
            }
        });
    });
});