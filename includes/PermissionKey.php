<?php 

const PR_add = ['add'];
const PR_edit = ['edit'];
const PR_delete = ['delete'];
const PR_upload = ['upload'];

const PR_admin = [
    ...PR_add,
    ...PR_edit,         
    ...PR_delete,
    ...PR_upload,
];

// defined("PR_adminq")
echo print_r(constant("PR_adminq"), true);

// class PermissionKey {

// }
$PR = [];
$PR['admin'] = ['add', 'edit', 'delete', 'upload'];