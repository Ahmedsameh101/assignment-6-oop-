<?php
declare(strict_types=1);

require_once __DIR__ . '/src/Resizable.php';
require_once __DIR__ . '/src/Square.php';
require_once __DIR__ . '/src/Vehicle.php';
require_once __DIR__ . '/src/BankAccount.php';
require_once __DIR__ . '/src/LibraryItem.php';
require_once __DIR__ . '/src/Book.php';
require_once __DIR__ . '/src/DVD.php';
require_once __DIR__ . '/src/File.php';
require_once __DIR__ . '/src/Validation.php';
require_once __DIR__ . '/src/Shape.php';
require_once __DIR__ . '/src/Triangle.php';
require_once __DIR__ . '/src/Rectangle.php';

function section(string $title): void
{
    echo PHP_EOL . str_repeat('-', 62) . PHP_EOL;
    echo $title . PHP_EOL;
    echo str_repeat('-', 62) . PHP_EOL;
}

function show(string $label, string $value): void
{
    printf("%-28s %s%s", $label, $value, PHP_EOL);
}

section('1) Interface Resizable / class Square');

$square = new Square(4.0);
show('Side before resize:', number_format($square->getSide(), 2));
show('Area before resize:', number_format($square->getArea(), 2));

$square->resize(2.0);
show('Side after resize(2):', number_format($square->getSide(), 2));
show('Area after resize(2):', number_format($square->getArea(), 2));


section('2) Class Vehicle');

$vehicle = new Vehicle('Toyota', 'Corolla', 2020);
show('getDetails():', $vehicle->getDetails());


section('3) Class BankAccount');

$account = new BankAccount('EG-100200300', 500.0);
show('Account number:', $account->getAccountNumber());
show('Opening balance:', number_format($account->getBalance(), 2));

$account->deposit(250.50);
show('After deposit 250.50:', number_format($account->getBalance(), 2));

$account->withdraw(100.00);
show('After withdraw 100.00:', number_format($account->getBalance(), 2));

section('4) Library system hierarchy');

$items = [
    new Book(101, 'Clean Code', 2008, 'Robert C. Martin', 464),
    new DVD(202, 'The Matrix', 1999, 136, '2'),
];

foreach ($items as $item) {
    show(get_class($item) . ':', $item->getInfo());
}


section('5) Class File / static getTotalSize()');

$files = [
    new File('report.pdf', 1024.5),
    new File('photo.jpg', 512.25),
    new File('notes.txt', 8.0),
];

foreach ($files as $file) {
    show($file->getName() . ' (KB):', number_format($file->getSize(), 2));
}
show('Total size (KB):', number_format(File::getTotalSize($files), 2));

section('6) Class Validation');

$emails = ['student@example.com', 'ahmed.sameh@eng.edu.eg', 'not-an-email', 'user@'];
foreach ($emails as $email) {
    show('Email ' . $email . ':', Validation::validateEmail($email) ? 'valid' : 'invalid');
}

$passwords = ['Str0ng!pass', 'weakpass', 'NoDigits!', 'Sh0rt!'];
foreach ($passwords as $password) {
    show('Password ' . $password . ':', Validation::validatePassword($password) ? 'valid' : 'invalid');
}

$usernames = ['ahmed_99', 'a', 'bad name!'];
foreach ($usernames as $username) {
    show('Username ' . $username . ':', Validation::validateUsername($username) ? 'valid' : 'invalid');
}

$phones = ['+201158943231', '01158943231', '12ab'];
foreach ($phones as $phone) {
    show('Phone ' . $phone . ':', Validation::validatePhone($phone) ? 'valid' : 'invalid');
}

show('Age 25 in 18..60:', Validation::validateIntRange('25', 18, 60) ? 'valid' : 'invalid');
show('Empty required field:', Validation::validateRequired('   ') ? 'valid' : 'invalid');

section('7) Abstract class Shape');

$shapes = [
    new Triangle(6.0, 4.0),
    new Rectangle(5.0, 3.0),
];

foreach ($shapes as $shape) {
    show(get_class($shape) . ' area:', number_format($shape->calculateArea(), 2));
}

section('Rules and exceptions');

$checks = [
    'resize(-1)' => static fn () => (new Square(4.0))->resize(-1.0),
    'withdraw more than balance' => static fn () => (new BankAccount('EG-1', 100.0))->withdraw(150.0),
    'deposit 0' => static fn () => (new BankAccount('EG-2', 100.0))->deposit(0.0),
    'vehicle year 1800' => static fn () => new Vehicle('Ford', 'Model T', 1800),
];

foreach ($checks as $label => $check) {
    try {
        $check();
        show($label . ':', 'no exception (unexpected)');
    } catch (Throwable $e) {
        show($label . ':', get_class($e) . ' - ' . $e->getMessage());
    }
}

echo PHP_EOL . 'Done.' . PHP_EOL;
