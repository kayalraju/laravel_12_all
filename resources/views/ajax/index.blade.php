<!-- resources/views/posts/index.blade.php -->

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Posts</title>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
</head>
<body>

<h1>Posts</h1>

<button id="createPostBtn">Create Post</button>

<div id="message"></div>

<table border="1" cellpadding="10" cellspacing="0">
    <thead>
        <tr>
            <th>Title</th>
            <th>Content</th>
            <th>Actions</th>
        </tr>
    </thead>
    <tbody id="postList">
        
    </tbody>
</table>

<!-- Create Post Form -->
<div id="createPostForm" style="display: none;">
    <h2>Create Post</h2>
    <form id="createPostFormSubmit">
        @csrf
        <label for="title">Title:</label>
        <input type="text" id="title" name="title" required><br>
        <label for="content">Content:</label>
        <textarea id="content" name="content" required></textarea><br>
        <button type="submit">Save Post</button>
    </form>
</div>

<script>
$(document).ready(function() {

    // Fetch posts and display
    function fetchPosts() {
        $.ajax({
            url: '{{ route("ajax.fetchData") }}',
            method: 'GET',
            success: function(response) {
                let postsHtml = '';
                $.each(response, function(index, post) {
                    postsHtml += `
                        <tr id="post-${post.id}">
                            <td>${post.title}</td>
                            <td>${post.content}</td>
                            <td>
                                <button class="editBtn" data-id="${post.id}">Edit</button>
                                <button class="deleteBtn" data-id="${post.id}">Delete</button>
                            </td>
                        </tr>
                    `;
                });
                $('#postList').html(postsHtml);
            }
        });
    }

    // Create post
    $('#createPostBtn').click(function() {
        $('#createPostForm').show();
    });

    $('#createPostFormSubmit').submit(function(e) {
        e.preventDefault();
        
        $.ajax({
            url: '{{ route("ajax.store") }}',
            method: 'POST',
            data: {
                _token: '{{ csrf_token() }}',
                title: $('#title').val(),
                content: $('#content').val()
            },
            success: function(response) {
                $('#message').html('<p>' + response.message + '</p>');
                $('#createPostForm').hide();
                fetchPosts();
                clearForm();
            }
        });
    });

    //clear input fields when form is shown
  function clearForm() {
        $('#title').val('');
        $('#content').val('');
    }

    // Edit post
    $(document).on('click', '.editBtn', function() {
        var postId = $(this).data('id');

        $.ajax({
            url: '{{ url("ajax.edit") }}/' + postId,
            method: 'GET',
            success: function(response) {
                $('#title').val(response.title);
                $('#content').val(response.content);
                $('#createPostForm').show();
                $('#createPostFormSubmit').submit(function(e) {
                    e.preventDefault();

                    $.ajax({
                        url: '{{ url("ajax.update") }}/' + postId,
                        method: 'PUT',
                        data: {
                            _token: '{{ csrf_token() }}',
                            title: $('#title').val(),
                            content: $('#content').val()
                        },
                        success: function(response) {
                            $('#message').html('<p>' + response.message + '</p>');
                            $('#createPostForm').hide();
                            fetchPosts();
                        }
                    });
                });
            }
        });
    });

    // Delete post
    $(document).on('click', '.deleteBtn', function() {
        var postId = $(this).data('id');

        $.ajax({
            url: '{{ url("ajax.destroy") }}/' + postId,
            method: 'DELETE',
            data: {
                _token: '{{ csrf_token() }}'
            },
            success: function(response) {
                $('#message').html('<p>' + response.message + '</p>');
                $('#post-' + postId).remove();
            }
        });
    });

    // Initial fetch
    fetchPosts();
});
</script>

</body>
</html>
