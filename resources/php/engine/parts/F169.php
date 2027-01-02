<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F169 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineG0;
$l4 = ($__bloodpdfEngineG0 - 16) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l4;
$l5 = 0;
$l3 = (F2720::run($l1, $l2, $l3));
if ((!(($l3 ^ \PHP_INT_MIN) < ($l2 ^ \PHP_INT_MIN)))) { goto B5; }
namespace\__storeI328($l0 + 8, 0);
namespace\__storeI64($l4 + 8, $l3);
$l1 = (F2740::run($l1, $l2, ($l4 + 8) & 0xFFFFFFFF));
namespace\__store24($l0 + 40, 0, 20, 1050607);
namespace\__storeI64($l0 + 64, $l3);
namespace\__storeI328($l0 + 72, $l1 & 255);
$l5 = 1;
B5:
namespace\__storeI328($l0, $l5);
$__bloodpdfEngineG0 = ($l4 + 16) & 0xFFFFFFFF;
}
}
