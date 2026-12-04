<?php
class Student{
    public $name;
    public $studentID;
    public $department;
    function sayHello(){
        echo "Hello I am a student!". "<br>";
    }
    public function __construct($name, $studentID, $department) {
        $this->name = $name;
        $this->studentID = $studentID;
        $this->department = $department;
    }
     function showInfo()
    {
        // Display student information
        echo "Name: " . $this->name . "<br>";
        echo "Student ID: " . $this->studentID . "<br>";
        echo "Department: " . $this->department;
    }

}
$student1 = new Student("Ahmad", 1001, "Computer Sceince"."<br>");
$student1->sayHello();
$student1->showInfo();
$student2 = new Student("Sara",1002,"Information Systems"."<br>");

$student2->showInfo();

?>
