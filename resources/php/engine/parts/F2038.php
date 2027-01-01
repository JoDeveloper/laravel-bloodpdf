<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2038 {
public static function run($l0) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineG0;
$l6 = 0;
$l7 = 0;
$l1 = ($__bloodpdfEngineG0 - 32) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l1;
$l2 = (namespace\__loadI32($l0));
$l3 = 36;
$l4 = (namespace\__loadI64($l0 + 8));
$l5 = $l4;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l4 === 0))) { goto B13; }
$l6 = (namespace\__loadI328U((((($l2 + $l3) & 0xFFFFFFFF) + 4294967295) & 0xFFFFFFFF)));
if ((((namespace\__loadI64($l0 + 16)) !== 0))) { goto B20; }
namespace\__store24($l1 + 8, 0, $l5, $l2);
F1669::run(($l1 + 8) & 0xFFFFFFFF, $l5, $l5, 1647649705);
$l2 = (namespace\__loadI32($l1 + 8));
$l5 = (namespace\__loadI64($l1 + 16));
namespace\__store24($l0, (namespace\__loadI64($l1 + 24)), $l5, $l2);
B20:
$l7 = ($l2 + $l3) & 0xFFFFFFFF;
namespace\__storeI328($l7, 0);
namespace\__storeI32((($l7 + 4294967292) & 0xFFFFFFFF), (((($l6 << (16 & 31)) & 0xFFFFFFFF) | (($l6 << (8 & 31)) & 0xFFFFFFFF)) | $l6) | 4278190080);
$l4 = (\is_int($v64 = $l4 + -1) ? $v64 : namespace\__add64($l4, -1));
$l3 = ($l3 + 40) & 0xFFFFFFFF;
continue 1;
}
B13:
$__bloodpdfEngineG0 = ($l1 + 32) & 0xFFFFFFFF;
}
}
