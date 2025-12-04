<?php
require_once 'UserNotFoundException.php';
function division(int $numerateur, int $denominateur): int
{

    return  $numerateur / $denominateur;
}

$a = 10;
$b = 4;
try {
    if ($b == 0) {
        throw new Exception('division par 0 !!');
    }
    echo 'la divison de ' . $a . '/' . $b . ' = ' . division($a, $b);
} catch (Exception $e) {
    echo ' Error : ' . $e->getMessage();
}


$users = [
    "alexis" => [
        "nom" => "Alexis",
        "age" => 20
    ],
    "jeremy" => [
        "nom" => "Jerymy",
        "age" => 18
    ],
];

function findUser(array $dataUser, string $userToFind): array {
    foreach ($dataUser as $userKey => $userValue){

        if ( $userToFind === $userKey) {
            return $userValue;
        }
    }
    return  [];
}
echo '<br/>';
try {
    $userFound = findUser($users , 'jeremy');
    if (empty($userFound)) {
        throw new UserNotFoundException('user not found');
    }
    echo 'nom ' . $userFound['nom'] . '<br>';
    echo 'age ' . $userFound['age'] . '<br>';
} catch (UserNotFoundException $e) {
    echo $e->getMessage();
}  finally {
    echo '<p>user search end ! </p>';
}


echo '<br/>';
var_dump($userFound);