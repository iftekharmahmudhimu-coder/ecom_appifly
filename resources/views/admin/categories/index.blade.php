<x-datatable 
    :title="$title ?? 'Categories'" 
    :columns="$columns"
    :url="$url"
    table-id="{{ $table_id }}"
    header-title="{{ $page_title }}"
    :action-button="$action_button ?? null"
/>

