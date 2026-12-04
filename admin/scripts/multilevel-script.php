<?php
if (isset($_POST['addcat'])) {
    $msg = create_category();
}

function create_category() {
    global $conn;
    $parent_id     = legal_input($_POST['parent_id']);
    $category_name = legal_input($_POST['category_name']);
    $query = $conn->prepare("INSERT INTO categories (parent_id, category_name) VALUES (?,?)");
    $query->bind_param('is', $parent_id, $category_name);
    if ($query->execute()) {
        return "Category created successfully";
    }
    return "Error: " . $conn->error;
}

$catData = multilevel_categories();

function multilevel_categories($parent_id = 0) {
    global $conn;
    $query = $conn->prepare('SELECT * FROM categories WHERE parent_id=?');
    $query->bind_param('i', $parent_id);
    $query->execute();
    $exec    = $query->get_result();
    $catData = [];
    while ($row = $exec->fetch_assoc()) {
        $catData[] = [
            'id'                => $row['id'],
            'parent_id'         => $row['parent_id'],
            'category_name'     => $row['category_name'],
            'nested_categories' => multilevel_categories($row['id'])
        ];
    }
    return $catData;
}

function display_option($nested_categories, $mark = ' ') {
    $option = '';
    foreach ($nested_categories as $nested) {
        $option .= '<option value="' . $nested['id'] . '">' . $mark . htmlspecialchars($nested['category_name']) . '</option>';
        if (!empty($nested['nested_categories'])) {
            $option .= display_option($nested['nested_categories'], $mark . '__');
        }
    }
    return $option;
}

function legal_input($value) {
    return htmlspecialchars(stripslashes(trim($value)));
}
