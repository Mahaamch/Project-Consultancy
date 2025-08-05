//unique cnic
function uniquecnic(unique_cnic) {
    var unique;
    $.ajax({
        method: "post",
        url: "uniquecustomercnic",
        async: false,
        data: {
            cnic: unique_cnic,
            _token: $('meta[name="csrf-token"]').attr("content"),
        },
        success: function (res) {
            if (res.status == "unique") {
                unique = JSON.parse(true);
            } else if (res.status == "non-unique") {
                unique = JSON.parse(false);
            }
        },
    });
    return unique;
}
//unique contact
function uniquecontact(unique_contact) {
    var unique;
    $.ajax({
        method: "post",
        url: "uniquecustomercontact",
        async: false,
        data: {
            contact: unique_contact,
            _token: $('meta[name="csrf-token"]').attr("content"),
        },
        success: function (res) {
            if (res.status == "unique") {
                unique = JSON.parse(true);
            } else if (res.status == "non-unique") {
                unique = JSON.parse(false);
            }
        },
    });
    return unique;
}
//unique mail
function uniquemail(unique_mail) {
    var unique;
    $.ajax({
        method: "post",
        url: "uniquecustomermail",
        async: false,
        data: {
            email: unique_mail,
            _token: $('meta[name="csrf-token"]').attr("content"),
        },
        success: function (res) {
            if (res.status == "unique") {
                unique = JSON.parse(true);
            } else if (res.status == "non-unique") {
                unique = JSON.parse(false);
            }
        },
    });
    return unique;
}
//unique customer
function uniquecust(unique_cust) {
    var unique;
    $.ajax({
        method: "post",
        url: "uniquecustomername",
        async: false,
        data: {
            cust_name: unique_cust,
            _token: $('meta[name="csrf-token"]').attr("content"),
        },
        success: function (res) {
            if (res.status == "unique") {
                unique = JSON.parse(true);
            } else if (res.status == "non-unique") {
                unique = JSON.parse(false);
            }
        },
    });
    return unique;
}

//supplier unique validation

//unique contact
function uniquesuppcontact(unique_contact) {
    var unique;
    $.ajax({
        method: "post",
        url: "uniquesuppliercontact",
        async: false,
        data: {
            contact: unique_contact,
            _token: $('meta[name="csrf-token"]').attr("content"),
        },
        success: function (res) {
            if (res.status == "unique") {
                unique = JSON.parse(true);
            } else if (res.status == "non-unique") {
                unique = JSON.parse(false);
            }
        },
    });
    return unique;
}
//unique mail
function uniquesuppmail(unique_mail) {
    var unique;
    $.ajax({
        method: "post",
        url: "uniquesuppliermail",
        async: false,
        data: {
            email: unique_mail,
            _token: $('meta[name="csrf-token"]').attr("content"),
        },
        success: function (res) {
            if (res.status == "unique") {
                unique = JSON.parse(true);
            } else if (res.status == "non-unique") {
                unique = JSON.parse(false);
            }
        },
    });
    return unique;
}
//unique customer
function uniquesupp(unique_supp) {
    var unique;
    $.ajax({
        method: "post",
        url: "uniquesuppliername",
        async: false,
        data: {
            cust_name: unique_supp,
            _token: $('meta[name="csrf-token"]').attr("content"),
        },
        success: function (res) {
            if (res.status == "unique") {
                unique = JSON.parse(true);
            } else if (res.status == "non-unique") {
                unique = JSON.parse(false);
            }
        },
    });
    return unique;
}

//<------------------------Product Category---------------------->
//product category uniqueness
function uniquecat(unique_cat) 
{
    var unique;
    $.ajax({
        method: "post",
        url: "uniquecat",
        async: false,
        data: {
            cat_name: unique_cat,
            _token: $('meta[name="csrf-token"]').attr("content"),
        },
        success: function (res) {
            if (res.status == "unique") {
                unique = JSON.parse(true);
            } else if (res.status == "non-unique") {
                unique = JSON.parse(false);
            }
        },
    });
    return unique;
}

// <-----------------unique uom---------------->
function uniqueuom(unique_uom) 
{
    var unique;
    $.ajax({
        method: "post",
        url: "uniqueuom",
        async: false,
        data: {
            uom_name: unique_uom,
            _token: $('meta[name="csrf-token"]').attr("content"),
        },
        success: function (res) {
            if (res.status == "unique") {
                unique = JSON.parse(true);
            } else if (res.status == "non-unique") {
                unique = JSON.parse(false);
            }
        },
    });
    return unique;
}