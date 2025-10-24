<?php
//muj code ale s pomoci ai (lepsi vzhled)
$instagramPosts = [
    [
        'username' => 'jan_novak',
        'image_url' => 'https://picsum.photos/900/600/?blur=4',
        'caption' => 'Krásný den v horách! 🌄',
        'likes' => 152,
        'comments' => [
            ['username' => 'eva_k', 'comment' => 'Nádhera! ❤️'],
            ['username' => 'petr_m', 'comment' => 'Kde to je?']
        ],
        'location' => 'Vysoké Tatry, Slovensko'
    ],
    [
        'username' => 'jan_novak',
        'image_url' => 'https://picsum.photos/450?grayscale',
        'caption' => 'Krásný den v horách! 🌄',
        'likes' => 98,
        'comments' => [
            ['username' => 'jarda_n', 'comment' => 'proc️'],
            ['username' => 'eva_k', 'comment' => 'Nádhera! ❤️'],
            ['username' => 'petr_m', 'comment' => 'Kde to je?']
        ],
        'location' => 'Vysoké Tatry, Slovensko'
    ],
    [
        'username' => 'jan_novak',
        'image_url' => 'https://picsum.photos/900/600/?blur=4',
        'caption' => 'Krásný den v horách! 🌄',
        'likes' => 210,
        'comments' => [
            ['username' => 'eva_k', 'comment' => 'Nádhera! ❤️'],
            ['username' => 'petr_m', 'comment' => 'Kde to je?']
        ],
        'location' => 'Vysoké Tatry, Slovensko'
    ]
];
?>
<!doctype html>
<html lang="cs">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Instagram Style Feed</title>
    <style>
        /* === ZÁKLADNÍ IG STYL === */
        body {
            margin: 0;
            font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, Helvetica, Arial, sans-serif;
            background-color: #000;
            color: #fff;
            display: flex;
            justify-content: center;
        }

        .feed-container {
            width: 100%;
            max-width: 500px;
            margin-top: 20px;
        }

        .insta-post {
            background-color: #121212;
            border: 1px solid #262626;
            border-radius: 10px;
            margin-bottom: 30px;
            overflow: hidden;
        }

        /* === HLAVIČKA POSTU === */
        .post-header {
            display: flex;
            align-items: center;
            padding: 10px 15px;
        }

        .profile-pic {
            width: 36px;
            height: 36px;
            border-radius: 50%;
            background: linear-gradient(45deg, #f99b4a, #d62976, #962fbf);
            padding: 2px;
            margin-right: 10px;
        }

        .profile-pic img {
            width: 100%;
            height: 100%;
            border-radius: 50%;
        }

        .username {
            font-weight: 600;
            font-size: 14px;
        }

        /* === OBRÁZEK === */
        .post-image img {
            width: 100%;
            height: auto;
        }

        /* === AKCE === */
        .post-actions {
            padding: 8px 15px;
            display: flex;
            align-items: center;
            gap: 15px;
            font-size: 14px;
        }

        /* === POPISEK === */
        .post-caption {
            padding: 0 15px 10px 15px;
            font-size: 14px;
        }

        .post-caption span {
            font-weight: 600;
            margin-right: 5px;
        }

        /* === KOMENTÁŘE === */
        .post-comments {
            padding: 0 15px 15px 15px;
            font-size: 13px;
            color: #ccc;
        }

        .post-comments span {
            font-weight: 600;
            color: #fff;
        }

        /* === NAVBAR === */
        .top-bar {
            position: fixed;
            top: 0;
            width: 100%;
            max-width: 500px;
            background-color: #000;
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 12px 15px;
            border-bottom: 1px solid #262626;
            font-weight: 600;
            font-size: 18px;
        }

        .top-bar img {
            width: 24px;
            height: 24px;
            filter: invert(1);
        }
    </style>
</head>
<body>
<div class="feed-container">
    <div class="top-bar">
        <span>Instagram</span>
        <img src="https://www.svgrepo.com/show/524271/message-circle.svg" alt="DM">
    </div>

    <div style="margin-top:60px;"> <!-- posun pod navbar -->
        <?php foreach ($instagramPosts as $post): ?>
            <div class="insta-post">
                <div class="post-header">
                    <div class="profile-pic">
                        <img src="https://picsum.photos/40?random=<?php echo rand(1,1000); ?>" alt="profile">
                    </div>
                    <div class="username"><?php echo $post['username']; ?></div>
                </div>

                <div class="post-image">
                    <img src="<?php echo $post['image_url']; ?>" alt="post image">
                </div>

                <div class="post-actions">
                    <span class="like-button"><?php echo $post['likes']; ?></span>
                </div>

                <div class="post-caption">
                    <span><?php echo $post['username']; ?></span><?php echo $post['caption']; ?>
                </div>

                <div class="post-comments">
                    <?php foreach ($post['comments'] as $comment): ?>
                        <div><span><?php echo $comment['username']; ?></span> <?php echo $comment['comment']; ?></div>
                    <?php endforeach; ?>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
</div>
</body>
</html>
