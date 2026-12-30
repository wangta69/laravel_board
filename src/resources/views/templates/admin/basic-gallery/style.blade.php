{{-- src/resources/views/templates/admin/basic-gallery/style.blade.php --}}
<style>
    .bbs.index {}

    .img-gallery div.gallery {
        margin: 5px;
        border: 1px solid #ccc;
        float: left;
        width: 205px;
    }

    .img-gallery div.gallery:hover {
        border: 1px solid #777;
    }

    .img-gallery div.gallery img {
        width: 100%;
        height: auto;
    }

    .img-gallery div.desc {
        padding: 15px 15px 0 15px;
        text-align: center;
    }

    .bbs.index .card-footer,
    .bbs.show .card-footer,
    .bbs.create .card-footer {
        text-align: right;
    }

    .bbs.show ul.link {
        list-style-type: none;
        padding: 0;
        margin: 0;
    }

    .bbs.show .card-body>div.row {
        border-bottom: 1px dotted #dfdede;
    }

    .bbs.create {}

    .comment-article ul {
        list-style-type: none;
    }

    .comment-article .comment-content {
        background-color: #f9f9f9;
        padding: 10px;
    }

    .comment-article.depth-1 {
        border-top: 1px solid #dfdddd;
    }

    .comment-article.depth-1 ul {
        margin-top: 20px;
    }

    .comment-article.depth-2 {
        padding-left: 20px;
    }

    .comment-article.depth-3 {
        padding-left: 40px;
    }

    .comment-article.depth-4 {
        padding-left: 60px;
    }

    .comment-article.depth-5 {
        padding-left: 80px;
    }

    .comment-article.depth-6 {
        padding-left: 100px;
    }
</style>
