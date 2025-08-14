<?php
interface Worker
{
    public function countSalary(): int;
}

abstract class WorkerDecorator implements Worker
{
    public Worker $worker;
    public function __construct(Worker $worker)
    {
        $this->worker = $worker;
    }
}

class Developer implements Worker
{
    public function countSalary(): int
    {
        return 20 * 3000;
    }
}

class DeveloperOvertime extends WorkerDecorator
{
    public function countSalary(): int
    {
        return $this->worker->countSalary() + $this->worker->countSalary() * 0.2;
    }
}

$developer = new Developer();
$developerOvertime = new DeveloperOvertime($developer);

var_dump($developer->countSalary());
var_dump($developerOvertime->countSalary());