<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1945 {
public static function run($l0, $l1, $l2, $l3, $l4) {
$l6 = 0;
$t0 = namespace\__loadI32($l1 + 20);
$l5 = (namespace\__loadI32($l4 + 24));
if ((($t0 >= $l5))) { goto B2; }
F90::run($l1, $l2, $l3, $l5);
B2:
if ((($l5 >= 32))) { goto B11; }
$t4 = namespace\__loadI64($l4 + 8);
$l2 = (namespace\__loadI32($l1 + 16));
$l5 = $l2 & (((4294967295 << ($l5 & 31)) & 0xFFFFFFFF) ^ 4294967295);
if ((!(($l5 ^ \PHP_INT_MIN) < ($t4 ^ \PHP_INT_MIN)))) { goto B10; }
$l5 = (namespace\__loadI32((((namespace\__loadI32($l4)) + (($l5 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF)));
$l4 = $l5 & 31;
$l6 = (namespace\__loadI32($l1 + 20));
if ((((($l4 + 4294967295) & 0xFFFFFFFF) >= $l6))) { goto B21; }
namespace\__storeI32($l1 + 20, ($l6 - $l4) & 0xFFFFFFFF);
namespace\__storeI32($l1 + 16, $l2 >> ($l4 & 31));
$l1 = $l5 >> (5 & 31);
$l4 = 0;
goto B20;
B21:
namespace\__storeI64($l0 + 24, 0);
namespace\__storeI64($l0 + 16, 30);
namespace\__storeI32($l0 + 12, 0);
$l4 = 1;
$l1 = 1055642;
B20:
namespace\__storeI328($l0, $l4);
namespace\__storeI32($l0 + 8, $l1);
return;
B11:
F47::run(1910039146, 15);
namespace\__trap();
B10:
namespace\f48(1910039146, 21);
namespace\__trap();
}
}
