<?php
$instagramPosts = [
    0 =>['username' => 'jan_novak',
    'image_url' => 'https://picsum.photos/900/600/?blur=4',
    'caption' => 'Krásný den v horách! 🌄',
    'likes' => 152,
    'comments' => [
        [
            'username' => 'eva_k',
            'comment' => 'Nádhera! ❤️',
            'timestamp' => '2025-10-15 08:32:00'
        ],
        [
            'username' => 'petr_m',
            'comment' => 'Kde to je?',
            'timestamp' => '2025-10-15 09:01:00'
        ]
    ],
    'location' => 'Vysoké Tatry, Slovensko'],

   //new poust

    1 =>['username' => 'jan_novak',
    'image_url' => 'https://picsum.photos/450?grayscale',
    'caption' => 'Krásný den v horách! 🌄',
    'likes' => 152,
    'comments' => [
        [
            'username' => 'jarda_n',
            'comment' => 'proc️',
            'timestamp' => '2025-10-15 08:32:00'
        ],
        [
            'username' => 'eva_k',
            'comment' => 'Nádhera! ❤️',
            'timestamp' => '2025-10-15 08:32:00'
        ],
        [
            'username' => 'petr_m',
            'comment' => 'Kde to je?',
            'timestamp' => '2025-10-15 09:01:00'
        ]
    ],
    'location' => 'Vysoké Tatry, Slovensko'],

    2 =>['username' => 'jan_novak',
    'image_url' => 'https://picsum.photos/900/600/?blur=4',
    'caption' => 'Krásný den v horách! 🌄',
    'likes' => 152,
    'comments' => [
        [
            'username' => 'eva_k',
            'comment' => 'Nádhera! ❤️',
            'timestamp' => '2025-10-15 08:32:00'
        ],
        [
            'username' => 'petr_m',
            'comment' => 'Kde to je?',
            'timestamp' => '2025-10-15 09:01:00'
        ]
    ],
    'location' => 'Vysoké Tatry, Slovensko'],
]
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <link rel="stylesheet" href="styles.css">
    <title>Document</title>
</head>
<body>
<!-- just do style of ig -->

<div>
<?php
foreach ($instagramPosts as $post) {
    echo '<div class="insta-posts">';
    echo '<div class="post-header">
        <div class="username">uzivatel123</div>
    </div>';
    echo  '<div>
        <img src="'.$post['image_url'].'" alt="" style="width:400px;height:400px;">
    </div>';

    echo '
            <div class="post-actions">
                <span class="like-button">' . "likes:" . $post['likes'].'</span>
            </div';

    echo '<br style="color:white;">';

        foreach ($post['comments'] as $comment) {
            //post comments
            echo
            '<div class="post-caption">
                <span>' . $comment['username'].'</span> ' . $comment['comment'] . '
                    </div>';
                    echo '</ul>';
        }
        echo '</div>';
        echo'</div>';
}
?>
</div>

<div class="footer">
    <img src="" alt="Domů">
    <img src="" alt="Hledat">
    <img src="" alt="Reels">
    <img src="" alt="Profil">
</div>
</body>
</html>
