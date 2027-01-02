<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2696 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineG0;
$l6 = 0;
$l4 = ($__bloodpdfEngineG0 - 48) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l4;
$l5 = 0;
if ((($l3 > 0))) { goto B7; }
if ((($l3 === -5764607523034234880))) { goto B7; }
$l5 = $l1;
$l6 = $l2;
goto B6;
B7:
$l6 = 0;
$l3 = 0;
if ((($l2 === 0))) { goto B6; }
if ((((23 ^ \PHP_INT_MIN) < ($l2 ^ \PHP_INT_MIN)))) { goto B20; }
F2697::run($l4, $l1, $l2);
$l3 = (namespace\__loadI64($l4 + 16));
$l6 = (namespace\__loadI64($l4 + 8));
$l5 = (namespace\__loadI64($l4));
goto B6;
B20:
F2698::run(($l4 + 24) & 0xFFFFFFFF, $l1, $l2);
$l3 = (namespace\__loadI64($l4 + 40));
$l6 = (namespace\__loadI64($l4 + 32));
$l5 = (namespace\__loadI64($l4 + 24));
B6:
namespace\__storeI64($l0 + 16, $l3);
namespace\__storeI64($l0 + 8, $l6);
namespace\__storeI64($l0, $l5);
$__bloodpdfEngineG0 = ($l4 + 48) & 0xFFFFFFFF;
}
}
