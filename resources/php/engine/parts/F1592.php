<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1592 {
public static function run($l0) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineG0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l1 = ($__bloodpdfEngineG0 - 96) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l1;
if ((((namespace\__loadF64($l0 + 2912)) == (0.0)))) { goto B13; }
$l2 = 1;
goto B12;
B13:
$l3 = (namespace\__loadI64($l0 + 2248));
namespace\__storeI64($l1 + 88, $l3);
$l4 = (namespace\__loadI64($l0 + 2104));
namespace\__storeI64($l1 + 72, $l4);
$t4 = namespace\__loadI32($l0 + 2240);
namespace\__storeI32($l1 + 80, (($l3 === 0)) ? 1299584 : $t4);
$t5 = namespace\__loadI32($l0 + 2096);
namespace\__storeI32($l1 + 64, (($l4 === 0)) ? 1299584 : $t5);
$l3 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l3 !== 2))) { goto B33; }
$l2 = 0;
goto B12;
B33:
$l5 = (\is_int($v64 = $l3 + 1) ? $v64 : namespace\__add64($l3, 1));
$l0 = ((($l1 + 64) & 0xFFFFFFFF) + (((($l3 & 0xFFFFFFFF)) << (4 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$l6 = (namespace\__loadI64($l0 + 8));
$l7 = (namespace\__loadI32($l0));
$l4 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l4 !== $l6))) { goto B48; }
$l3 = $l5;
continue 2;
B48:
F1582::run(($l1 + 8) & 0xFFFFFFFF, ($l7 + (((($l4 & 0xFFFFFFFF)) << (6 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF);
namespace\__storeI328($l1 + 7, (namespace\__loadI328U($l1 + 32)));
namespace\__storeI328($l1 + 6, (namespace\__loadI328U($l1 + 8)));
$l4 = (\is_int($v64 = $l4 + 1) ? $v64 : namespace\__add64($l4, 1));
$l0 = ($l1 + 6) & 0xFFFFFFFF;
$l3 = 2;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l3 === 0))) { continue 2; }
$l3 = (\is_int($v64 = $l3 + -1) ? $v64 : namespace\__add64($l3, -1));
$l2 = 1;
$l8 = (namespace\__loadI328U($l0));
$l0 = ($l0 + 1) & 0xFFFFFFFF;
if (((($l8 & 6) !== 2))) { continue 1; }
break;
}
break;
}
break;
}
B12:
$__bloodpdfEngineG0 = ($l1 + 96) & 0xFFFFFFFF;
return $l2;
}
}
