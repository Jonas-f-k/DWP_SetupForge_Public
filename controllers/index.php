<?php
$about = $cms->page('about');
$newest = array_slice($posts->all(), 0, 6);
$hot = $posts->hot();
$sticky = $posts->sticky();
$latestComments = $posts->latestComments();
