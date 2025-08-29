<?php declare(strict_types=1);

const OPERATION_EXIT = 0;
const OPERATION_ADD = 1;
const OPERATION_DELETE = 2;
const OPERATION_PRINT = 3;

$operations = [
    OPERATION_EXIT => OPERATION_EXIT . '. Завершить программу.',
    OPERATION_ADD => OPERATION_ADD . '. Добавить товар в список покупок.',
    OPERATION_DELETE => OPERATION_DELETE . '. Удалить товар из списка покупок.',
    OPERATION_PRINT => OPERATION_PRINT . '. Отобразить список покупок.',
];

$items = [];

$currentList = function (array &$items)
{
    echo 'Текущий список покупок:' . PHP_EOL;
    echo implode("\n", $items) . "\n";
    echo 'Всего ' . count($items) . ' позиций. '. PHP_EOL;
};

$erasePos = function (array &$items)
{
    echo 'Введение название товара для удаления из списка:' . PHP_EOL . '> ';
    $itemName = trim(fgets(STDIN));
    if (in_array($itemName, $items, true) !== false) {
        while (($key = array_search($itemName, $items, true)) !== false) {
            unset($items[$key]);
        }
    }
};

function basicFunc(int $op, array &$operations, array &$items, callable $cList, callable $ePos):void
{
    if ($op === OPERATION_ADD) {
        echo "Введение название товара для добавления в список: \n> ";
        $itemName = trim(fgets(STDIN));
        $items[] = $itemName;
    } elseif ($op === OPERATION_DELETE) {
        $cList($items);
        $ePos($items);
    } elseif ($op === OPERATION_PRINT) {
        $cList($items);        
        echo 'Нажмите enter для продолжения';
        fgets(STDIN);
    } 
}

function start(array &$operations):int
{    
    echo PHP_EOL . 'Выберите операцию для выполнения: ' . PHP_EOL;    
    echo implode(PHP_EOL, $operations) . PHP_EOL . '> ';    
    $operationNumber = intval(trim(fgets(STDIN)));
    return $operationNumber;
}

do {
    $operationNumber = start($operations);
    if (!array_key_exists($operationNumber, $operations)) {
        system('cls');
        echo '!!! Неизвестный номер операции, повторите попытку.' . PHP_EOL;
    } else {
        echo 'Выбрана операция: '  . $operations[$operationNumber] . PHP_EOL;
        basicFunc($operationNumber, $operations, $items, $currentList, $erasePos);
    }
    
} while ($operationNumber > 0 );

echo 'Программа завершена' . PHP_EOL;


?>

