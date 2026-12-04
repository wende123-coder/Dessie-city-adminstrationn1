// ============= admin role toggle ==============
$(document).on('click', '.adminRole', function(e){
    var el   = $(this);
    var name = $(this).attr('name');
    var id   = $(this).attr('rel');
    $.ajax({
        method: "GET",
        url: "scripts/backend-script.php",
        data: {tableName: name, id: id, role: 'admin'},
        success: function(data){
            if (data == 'fas fa-user-alt-slash iconRole') {
                el.attr('class', 'text-secondary adminRole');
            } else if (data == 'fas fa-user-alt iconRole') {
                el.attr('class', 'text-success adminRole');
            }
            el.find('.iconRole').attr('class', data);
        }
    });
});

// ======= Insert data through admin form ==========
$(document).on('submit','#adminForm',function(e){
    e.preventDefault();
    var name = $(this).attr('name');
    $.ajax({
        method: "POST",
        url: "scripts/backend-script.php?name=" + name,
        data: $(this).serialize(),
        beforeSend: function(){
            $('button[type="submit"]').attr('disabled','disabled').text('Saving...');
        },
        success: function(data){
            $('#adminForm').find('input').val('');
            $('#adminForm').find('textarea').val('');
            $('button[type="submit"]').removeAttr('disabled').text('Save');
            $('#alertBox').html(data).fadeIn();
        }
    });
});

// ========= update data through update form ============
$(document).on('submit','#updateForm',function(e){
    e.preventDefault();
    var formData = new FormData(this);
    var name     = $(this).attr('name');
    var id       = $(this).attr('rel');
    $.ajax({
        method: "POST",
        url: "scripts/backend-script.php?name=" + name + "&id=" + id,
        data: formData,
        cache: false,
        contentType: false,
        processData: false,
        beforeSend: function(){
            $('button[type="submit"]').attr('disabled','disabled');
        },
        success: function(data){
            $('button[type="submit"]').removeAttr('disabled');
            $('#alertBox').html(data).fadeIn();
        }
    });
});

// ============= delete data from database =============
$(document).on('click','.delete',function(e){
    e.preventDefault();
    var el   = $(this);
    var id   = $(this).attr('id');
    var name = $(this).attr('name');
    if ($('#confirmBox').css("display") == "none") {
        $('#confirmBox').fadeIn();
        $('#confirmBox').find('button').off('click').on('click', function(){
            if ($(this).val() == 1){
                $.ajax({
                    type: "GET",
                    url: "scripts/backend-script.php",
                    data: {deleteId: id, deleteData: name},
                    dataType: "html",
                    success: function(data){
                        $("#showTable").html(data);
                        $('#alertBox').html(data).fadeIn();
                        el.parents('tr').remove();
                    }
                });
            }
            $('#confirmBox').fadeOut();
        });
    }
});

// === display alert message within a time interval ======
window.setInterval(function(){
    if ($('#alertBox').css("display") == "block") {
        $('#alertBox').fadeOut();
    }
}, 3000);

// ====== open page by clicking links ==============
$(document).on('click','a.content-link', function(e){
    e.preventDefault();
    history.pushState(null, '', $(this).attr('href'));
    var cat    = getUrlParameter('cat');
    var subcat = getUrlParameter('subcat');
    var view   = getUrlParameter('view');
    var edit   = getUrlParameter('edit');
    if (cat != '' && subcat != ''){
        $.ajax({
            type: "GET",
            url: "scripts/dynamic-page.php",
            data: {cat: cat, subcat: subcat, view: view, edit: edit},
            dataType: "html",
            success: function(data){
                $('#dynamic-page').html(data);
            }
        });
    } else {
        $('#dynamic-page').html("This file does not exist");
    }
});

// get query string value from url
function getUrlParameter(sParam) {
    var sPageURL      = window.location.search.substring(1);
    var sURLVariables = sPageURL.split('&');
    for (var i = 0; i < sURLVariables.length; i++) {
        var sParameterName = sURLVariables[i].split('=');
        if (sParameterName[0] === sParam) {
            return sParameterName[1] === undefined ? true : decodeURIComponent(sParameterName[1]);
        }
    }
}
