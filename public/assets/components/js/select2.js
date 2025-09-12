$(function () {
    $('select[data-toggle="select2"]').each(function(index, el){
        const selectEL       = $(el);
        const placeholder    = selectEL.data('toggle-placeholder');
        const ajax           = selectEL.data('toggle-url');
        const multiple       = selectEL.data('toggle-multiple') !== undefined && selectEL.data('toggle-multiple') !== null;
        const oldIds         = selectEL.data('toggle-old') || [];

        if(!selectEL.data('select2')){

            if (ajax) {
                // 🔹 Preload semua data sekali
                $.ajax({
                    url: ajax,
                    type: 'POST',
                    dataType: 'json',
                    data: {
                        _token: $('meta[name="csrf-token"]').attr('content')
                    },
                    success: function(data) {
                        // inject data langsung ke select2
                        selectEL.select2({
                            placeholder: placeholder,
                            allowClear: true,
                            multiple: multiple,
                            data: data.map(item => ({ id: item.id, text: item.text }))
                        });

                        // kalau ada oldIds (edit form)
                        if (oldIds.length) {
                            oldIds.forEach(id => {
                                const found = data.find(d => d.id == id);
                                if (found) {
                                    const option = new Option(found.text, found.id, true, true);
                                    selectEL.append(option);
                                }
                            });
                            selectEL.trigger('change');
                        }
                    }
                });
            } else {
                // kalau tidak ada ajax, tetap jalankan select2 biasa
                selectEL.select2({
                    placeholder: placeholder,
                    allowClear: true,
                    multiple: multiple
                });
            }
        }
    });
});
