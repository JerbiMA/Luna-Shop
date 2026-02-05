   
$(function() {
    "use strict";
    // validation needs name of the element
    $('.msc').multiselect();

    // initialize after multiselect
    $('#basic-form').parsley();

    //Multi-select
    $('#optgroup').multiSelect({ selectableOptgroup: true });
});