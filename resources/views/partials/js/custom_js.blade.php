<script>

    function getLGA(state_id){
        var url = '{{ route('get_lga', [':id']) }}';
        url = url.replace(':id', state_id);
        var lga = $('#lga_id');

        $.ajax({
            dataType: 'json',
            url: url,
            success: function (resp) {
                //console.log(resp);
                lga.empty();
                $.each(resp, function (i, data) {
                    lga.append($('<option>', {
                        value: data.id,
                        text: data.name
                    }));
                });

            }
        })
    }

    function getClassSections(class_id, destination){
        var url = '{{ route('get_class_sections', [':id']) }}';
        url = url.replace(':id', class_id);
        var section = destination ? $(destination) : $('#section_id');

        $.ajax({
            dataType: 'json',
            url: url,
            success: function (resp) {
                //console.log(resp);
                section.empty();
                $.each(resp, function (i, data) {
                    section.append($('<option>', {
                        value: data.id,
                        text: data.name
                    }));
                });

            }
        })
    }

    function getClassSubjects(class_id){
        var url = '{{ route('get_class_subjects', [':id']) }}';
        url = url.replace(':id', class_id);
        var section = $('#section_id');
        var subject = $('#subject_id');

        $.ajax({
            dataType: 'json',
            url: url,
            success: function (resp) {
                console.log(resp);
                section.empty();
                subject.empty();
                $.each(resp.sections, function (i, data) {
                    section.append($('<option>', {
                        value: data.id,
                        text: data.name
                    }));
                });
                $.each(resp.subjects, function (i, data) {
                    subject.append($('<option>', {
                        value: data.id,
                        text: data.name
                    }));
                });

            }
        })
    }


    {{-- Notifications unified with AL-TAQWA Personal Toast Engine --}}

    function getNotificationContext(form) {
        if (form && form.length) {
            var cardTitle = form.closest('.card').find('.card-title').first().text().trim();
            if (cardTitle) return cardTitle.replace(/\s+/g, ' ');
        }
        var pageHeading = $('#page-header .page-title h4 span').first().text().trim();
        return pageHeading ? pageHeading.replace(/\s+/g, ' ') : '';
    }

    function pop(data){
        if (window.AltaqwaNotify && typeof window.AltaqwaNotify.personalize === 'function') {
            window.AltaqwaNotify.personalize(data.type || 'info', data.msg || '', data.title || '');
            return;
        }
        swal({
            title: data.title ? data.title : 'Oops...',
            text: data.msg,
            icon: data.type
        });
    }

    function flash(data){
        var normalizedType = data.type === 'danger' ? 'error' : (data.type || 'info');
        if (window.AltaqwaNotify && typeof window.AltaqwaNotify.personalize === 'function') {
            window.AltaqwaNotify.personalize(normalizedType, data.msg || '', data.context || '');
            return;
        }
        new PNotify({
            text: data.msg,
            type: data.type,
            hide : data.type !== "danger"
        });
    }

    function confirmDelete(id) {
        swal({
            title: "Are you sure?",
            text: "Once deleted, you will not be able to recover this item!",
            icon: "warning",
            buttons: true,
            dangerMode: true
        }).then(function(willDelete){
            if (willDelete) {
             $('form#item-delete-'+id).submit();
            }
        });
    }

    function confirmReset(id) {
        swal({
            title: "Are you sure?",
            text: "This will reset this item to default state",
            icon: "warning",
            buttons: true,
            dangerMode: true
        }).then(function(willDelete){
            if (willDelete) {
             $('form#item-reset-'+id).submit();
            }
        });
    }

    $('form#ajax-reg').on('submit', function(ev){
        ev.preventDefault();
        submitForm($(this), 'store');
        $('#ajax-reg-t-0').get(0).click();
    });

    $('form.ajax-pay').on('submit', function(ev){
        ev.preventDefault();
        submitForm($(this), 'store');

//        Retrieve IDS
        var form_id = $(this).attr('id');
        var td_amt = $('td#amt-'+form_id);
        var td_amt_paid = $('td#amt_paid-'+form_id);
        var td_bal = $('td#bal-'+form_id);
        var input = $('#val-'+form_id);

        // Get Values
        var amt = parseInt(td_amt.data('amount'));
        var amt_paid = parseInt(td_amt_paid.data('amount'));
        var amt_input = parseInt(input.val());

//        Update Values
        amt_paid = amt_paid + amt_input;
        var bal = amt - amt_paid;

        td_bal.text(''+bal);
        td_amt_paid.text(''+amt_paid).data('amount', ''+amt_paid);
        input.attr('max', bal);
        bal < 1 ? $('#'+form_id).fadeOut('slow').remove() : '';
    });

    $('form.ajax-store').on('submit', function(ev){
        ev.preventDefault();
        submitForm($(this), 'store');
        var div = $(this).data('reload');
        div ? reloadDiv(div) : '';
    });

    $('form.ajax-update').on('submit', function(ev){
        ev.preventDefault();
        submitForm($(this));
        var div = $(this).data('reload');
        div ? reloadDiv(div) : '';
    });

    $('.download-receipt').on('click', function(ev){
        ev.preventDefault();
        $.get($(this).attr('href'));
        flash({msg : '{{ 'Download in Progress' }}', type : 'info'});
    });

    function reloadDiv(div){
        var url = window.location.href;
        url = url + ' '+ div;
        $(div).load( url );
    }

    function submitForm(form, formType){
        var btn = form.find('button[type=submit]');
        disableBtn(btn);
        var ajaxOptions = {
            url:form.attr('action'),
            type:'POST',
            cache:false,
            processData:false,
            dataType:'json',
            contentType:false,
            data:new FormData(form[0])
        };
        var ctxLabel = getNotificationContext(form);
        var req = $.ajax(ajaxOptions);
        req.done(function(resp){
            if (resp && resp.ok) {
                flash({ msg: resp.msg || '', type: 'success', context: ctxLabel });
            } else {
                flash({ msg: (resp && resp.msg) ? resp.msg : 'Your changes could not be saved.', type: 'danger', context: ctxLabel });
            }
            hideAjaxAlert();
            enableBtn(btn);
            formType == 'store' ? clearForm(form) : '';
            scrollTo('body');
            return resp;
        });
        req.fail(function(e){
            var first = (window.AltaqwaNotifyUser && window.AltaqwaNotifyUser.firstName) ? (', ' + window.AltaqwaNotifyUser.firstName) : '';
            if (e.status == 422){
                var errors = (e.responseJSON && e.responseJSON.errors) ? e.responseJSON.errors : { error: [(e.responseJSON && e.responseJSON.message) || 'Please check the form inputs and try again.'] };
                displayAjaxErr(errors);
                var firstErr = '';
                $.each(errors, function(k, v){ if (!firstErr) firstErr = Array.isArray(v) ? v[0] : v; });
                if (window.AltaqwaNotify) {
                    window.AltaqwaNotify.show({
                        type: 'error',
                        title: 'Not Saved' + first,
                        message: firstErr || 'Could not save your changes. Please review the form errors.'
                    });
                }
            } else if (e.status == 401 || e.status == 419) {
                var authMsg = 'You are not logged in or your session expired. Please log in again before saving.';
                displayAjaxErr([authMsg]);
                if (window.AltaqwaNotify) {
                    window.AltaqwaNotify.show({ type: 'warning', title: 'Not Logged In / Session Expired', message: authMsg });
                }
            } else if (e.status == 403) {
                var permMsg = (e.responseJSON && e.responseJSON.message) || 'You do not have permission to save this change.';
                displayAjaxErr([permMsg]);
                if (window.AltaqwaNotify) {
                    window.AltaqwaNotify.show({ type: 'error', title: 'Permission Denied' + first, message: permMsg });
                }
            } else if (e.status == 404) {
                var notFoundMsg = 'Requested record or resource was not found. Changes were not saved.';
                displayAjaxErr([notFoundMsg]);
                if (window.AltaqwaNotify) {
                    window.AltaqwaNotify.show({ type: 'error', title: 'Not Saved — Not Found' + first, message: notFoundMsg });
                }
            } else {
                var srvMsg = (e.responseJSON && e.responseJSON.message) || 'Your changes could not be saved due to a server error. Please check for duplicate entries or try again.';
                displayAjaxErr([srvMsg]);
                if (window.AltaqwaNotify) {
                    window.AltaqwaNotify.show({ type: 'error', title: 'Not Saved — Server Error' + first, message: srvMsg });
                }
            }
            enableBtn(btn);
            return e.status;
        });
    }

    function disableBtn(btn){
        var btnText = btn.data('text') ? btn.data('text') : 'Submitting';
        btn.prop('disabled', true).html('<i class="icon-spinner mr-2 spinner"></i>' + btnText);
    }

    function enableBtn(btn){
        var btnText = btn.data('text') ? btn.data('text') : 'Submit Form';
        btn.prop('disabled', false).html(btnText + '<i class="icon-paperplane ml-2"></i>');
    }

    function displayAjaxErr(errors){
        $('#ajax-alert').show().html(' <div class="alert alert-danger border-0 alert-dismissible" id="ajax-msg"><button type="button" class="close" data-dismiss="alert"><span>&times;</span></button></div>');
        $.each(errors, function(k, v){
            $('#ajax-msg').append('<span><i class="icon-arrow-right5"></i> '+ v +'</span><br/>');
        });
        scrollTo('body');
    }

    function scrollTo(el){
        $('html, body').animate({
            scrollTop:$(el).offset().top
        }, 2000);
    }

    function hideAjaxAlert(){
        $('#ajax-alert').hide();
    }

    function clearForm(form){
        form.find('.select, .select-search').val([]).select2({ placeholder: 'Select...'});
        form[0].reset();
    }

    // Global safety fallback for inline AJAX calls that fail with auth/server errors without showing their own alert
    if (window.jQuery) {
        $(document).ajaxError(function(event, jqXHR, settings, thrownError) {
            if (!jqXHR || jqXHR.status === 0 || thrownError === 'abort') return;
            if ($('#altaqwaToastContainer .altaqwa-toast-item').length > 0) return;
            if (!window.AltaqwaNotify) return;
            if (jqXHR.status === 401 || jqXHR.status === 419) {
                window.AltaqwaNotify.show({
                    type: 'warning',
                    title: 'Not Logged In / Session Expired',
                    message: 'Please log in again to save or view this update.'
                });
            } else if (jqXHR.status === 403) {
                window.AltaqwaNotify.show({
                    type: 'error',
                    title: 'Permission Denied',
                    message: (jqXHR.responseJSON && jqXHR.responseJSON.message) || 'You are not authorized for this action.'
                });
            }
        });
    }



</script>