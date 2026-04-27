<?php $this->load->view('posts/header'); ?>

<div class="card">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
        <h2>All Posts</h2>
        <a href="<?php echo base_url('posts/create'); ?>" class="btn btn-success">+ Create New Post</a>
    </div>
    
    <?php if(empty($posts)): ?>
        <div class="text-center" style="padding: 40px;">
            <p style="font-size: 18px; color: #666;">No posts found. Create your first post!</p>
            <a href="<?php echo base_url('posts/create'); ?>" class="btn btn-primary" style="margin-top: 20px;">Create Post</a>
        </div>
    <?php else: ?>
        <table>
            <thead>
                <tr>
                    <th style="width: 50px;">ID</th>
                    <th style="width: 100px;">Image</th>
                    <th>Title</th>
                    <th>Author</th>
                    <th style="width: 250px;">Article Preview</th>
                    <th style="width: 200px;">Actions</th>
                </tr>
            </thead>
           <tbody>
            <?php $no = 1; foreach ($posts as $post): ?>
            <tr>
                <td><?php echo $no++; ?></td>
                <td>
                    <?php if ($post->image_url): ?>
                        <img src="<?php echo $post->image_url; ?>" width="80" alt="img">
                    <?php else: ?>
                        -
                    <?php endif; ?>
                </td>
                <td><?php echo htmlspecialchars($post->title); ?></td>
                <td><?php echo htmlspecialchars($post->author); ?></td>
                <td><?php echo substr(htmlspecialchars($post->article), 0, 50); ?>...</td>
                <td><?php echo date('d M Y', strtotime($post->created_at)); ?></td>
                <td>
                    <a href="<?php echo base_url('posts/show/' . $post->id); ?>">View</a> |
                    <a href="<?php echo base_url('posts/edit/' . $post->id); ?>">Edit</a> |
                    <a href="<?php echo base_url('posts/delete/' . $post->id); ?>"
                       onclick="return confirm('Yakin hapus?')">Delete</a>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
        </table>
    <?php endif; ?>
</div>

<?php $this->load->view('posts/footer'); ?>
