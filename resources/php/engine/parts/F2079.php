<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2079 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineG0;
$l4 = 0;
$l5 = 0;
$l3 = ($__bloodpdfEngineG0 - 80) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l3;
namespace\__zero24($l3 + 56);
$l2 = ($l2 & 1) ? 65 : 97;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l1 === 0))) { goto B11; }
$l1 = ($l1 + 4294967295) & 0xFFFFFFFF;
$t1 = $l1;
$l1 = namespace\__divu($l1, 26);
F1377::run(($l3 + 56) & 0xFFFFFFFF, ($l2 + (($t1 + ((($l1 * 230) & 0xFFFFFFFF))) & 0xFFFFFFFF)) & 0xFFFFFFFF);
continue 1;
}
B11:
$l4 = (namespace\__loadI64($l3 + 64));
namespace\f97(($l3 + 32) & 0xFFFFFFFF, $l4);
$l2 = (namespace\__loadI32($l3 + 56));
$l1 = ((((($l4 & 0xFFFFFFFF)) + $l2) & 0xFFFFFFFF) + 4294967295) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l4 === 0))) { goto B29; }
$t5 = namespace\__loadI328U($l1);
namespace\f99(($l3 + 32) & 0xFFFFFFFF, $t5);
$l1 = ($l1 + 4294967295) & 0xFFFFFFFF;
$l4 = (\is_int($v64 = $l4 + -1) ? $v64 : namespace\__add64($l4, -1));
continue 1;
}
B29:
if ((((namespace\__loadI64($l3 + 72)) === 0))) { goto B41; }
namespace\f85($l2);
B41:
F709::run(($l3 + 8) & 0xFFFFFFFF, ($l3 + 32) & 0xFFFFFFFF);
$l1 = (namespace\__loadI32($l3 + 12));
$l4 = (namespace\__loadI64($l3 + 16));
$l5 = (namespace\__loadI64($l3 + 24));
namespace\__storeI32($l0, (namespace\__loadI32($l3 + 8)));
namespace\__storeI64($l0 + 16, $l5);
namespace\__storeI64($l0 + 8, $l4);
namespace\__storeI32($l0 + 4, $l1);
$__bloodpdfEngineG0 = ($l3 + 80) & 0xFFFFFFFF;
}
}
