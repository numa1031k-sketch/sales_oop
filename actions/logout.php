<?php
    // This is a sample comment for git
    // This will make changes to git repo
    
    session_start();
    session_unset();
    session_destroy();

    header("location: ../views");
    exit;