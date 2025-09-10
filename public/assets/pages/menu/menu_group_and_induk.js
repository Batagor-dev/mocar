$(function(){
    let selectGroupElement = $('#menu_group_id');
    let selectIndukElement = $('#menu_id');
    let selectPermissionGroupElement = $('#permission_group_id');

    if(selectGroupElement){
        selectGroupElement.select2({
            placeholder: "Pilih Menu Group",
            allowClear: true,
            ajax: {
                url : '/menu/datamenugroups',
                type : 'POST',
                dataType : "json",
                delay : 250,
                data : function(params){
                    if (params.term && params.term.trim() !== '') {
                        return {
                            _token: $('meta[name="csrf-token"]').attr('content'),
                            search: params.term
                        };
                    } else {
                        return false;
                    }
                },
                processResults: function(data){
                    return {
                        results: data.map(function(item){
                            return item;
                        }),
                    }
                },
                cache: true
            },
        });
        selectGroupElement.on('change',function(e){
            let selectGroupElementVal = $(this).val();
            if(selectIndukElement){
                selectIndukElement.select2({
                    placeholder: "Pilih Menu Induk",
                    allowClear: true,
                    ajax: {
                        url : '/menu/datamenus',
                        type : 'POST',
                        dataType : "json",
                        delay : 250,
                        data : function(params){
                            if (params.term && params.term.trim() !== '') {
                                return {
                                    _token: $('meta[name="csrf-token"]').attr('content'),
                                    search: params.term,
                                    group : selectGroupElementVal,
                                    parent : true,
                                };
                            } else {
                                return false;
                            }
                        },
                        processResults: function(data){
                            return {
                                results: data.map(function(item){
                                    return item;
                                }),
                            }
                        },
                        cache: true
                    },
                })
            }
        })
        // Load old/edit value
        const oldIdsGroupMenu    = selectGroupElement.data('old') || [];
        if (oldIdsGroupMenu.length) {
            $.ajax({
                url:'/menu/datamenugroups',
                method:"POST",
                data:{
                    _token: $('meta[name="csrf-token"]').attr('content'),
                    ids: oldIdsGroupMenu
                },
                error:function(error){
                },
                success:function(res){
                    res.forEach(item => {
                        const option = new Option(item.text, item.id, true, true);
                        selectGroupElement.append(option);
                    });
                }
            })
            selectGroupElement.trigger('change');
        }
    }

    if(selectIndukElement){
        selectIndukElement.select2({
            placeholder: "Pilih Menu Induk",
            allowClear: true,
        })
        const oldIdsMenu    = selectIndukElement.data('old') || [];
        if (oldIdsMenu.length) {
            $.ajax({
                url:'/menu/datamenus',
                method:"POST",
                data:{
                    _token: $('meta[name="csrf-token"]').attr('content'),
                    ids: oldIdsMenu
                },
                error:function(error){
                },
                success:function(res){
                    res.forEach(item => {
                        const option = new Option(item.text, item.id, true, true);
                        selectIndukElement.append(option);
                    });
                }
            })
            selectIndukElement.trigger('change');
        }
    }

    if(selectPermissionGroupElement){
        selectPermissionGroupElement.select2({
            placeholder: "Pilih Permission Group",
            allowClear: true,
            ajax: {
                url : '/menu/datapermissiongroups',
                type : 'POST',
                dataType : "json",
                delay : 250,
                data : function(params){
                    if (params.term && params.term.trim() !== '') {
                        return {
                            _token: $('meta[name="csrf-token"]').attr('content'),
                            search: params.term,
                        };
                    } else {
                        return false;
                    }
                },
                processResults: function(data){
                    return {
                        results: data.map(function(item){
                            return item;
                        }),
                    }
                },
                cache: true
            },
        })

        const oldIdsPermissionGroup    = selectPermissionGroupElement.data('old') || [];
        if (oldIdsPermissionGroup.length) {
            $.ajax({
                url:'/menu/datapermissiongroups',
                method:"POST",
                data:{
                    _token: $('meta[name="csrf-token"]').attr('content'),
                    ids: oldIdsPermissionGroup
                },
                error:function(error){
                },
                success:function(res){
                    res.forEach(item => {
                        const option = new Option(item.text, item.id, true, true);
                        selectPermissionGroupElement.append(option);
                    });
                }
            })
            selectPermissionGroupElement.trigger('change');
        }
    }
});
