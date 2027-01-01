<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2572 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5) {
$l6 = 0;
if (((((int)((($l1 & 7) === 0))) === 0))) { goto B3; }
$l6 = (F2576::run($l4));
if (((($l6 ^ \PHP_INT_MIN) < ($l4 ^ \PHP_INT_MIN)))) { goto B2; }
$l1 = (F2568::run($l1, $l3, $l2, $l6, 1, 16, $l5));
namespace\__storeI64($l0 + 8, $l6);
namespace\__storeI64($l0, $l1);
return;
B3:
F24::run(19, 0);
namespace\__trap();
B2:
F24::run(7, $l5);
namespace\__trap();
}
}
