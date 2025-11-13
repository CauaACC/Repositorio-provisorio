<?php

class MainController
{
    public function __construct()
    {
    }
    public function index()
    {
        include "view/home.php";
    }

    public function calc()
    {
        include "view/calc.php";
    }
    public function login()
    {
        include "view/login.php";
    }
}