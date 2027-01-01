<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F649 {
public static function run($l0, $l1) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l7 = 0;
$l2 = ($__bloodpdfEngineG0 - 112) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l2;
$l3 = (namespace\__loadI64($l1 + 16));
$l4 = (namespace\__loadI64($l1 + 8));
$l5 = $l4;
$l6 = (namespace\__loadI32($l1));
$l1 = $l6;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l5 === 0))) { goto B14; }
namespace\__copy($__bloodpdfEngineM, ($l2 + 8) & 0xFFFFFFFF, $l1, 104);
if ((($l3 !== 0))) { goto B20; }
F331::run(($l2 + 8) & 0xFFFFFFFF);
B20:
namespace\f474($l0, ($l2 + 8) & 0xFFFFFFFF);
$l5 = (\is_int($v64 = $l5 + -1) ? $v64 : namespace\__add64($l5, -1));
$l1 = ($l1 + 104) & 0xFFFFFFFF;
continue 1;
}
B14:
$l5 = (namespace\__loadI64(0 + 1298840));
$l7 = $l5 & 4294967295;
namespace\__storeI64(0 + 1298840, ((($l7 === 4294967295)) ? 4294967295 : ((\is_int($v64 = $l7 + 1) ? $v64 : namespace\__add64($l7, 1)))) | ($l5 & -4294967296));
namespace\f154($l6, ($l6) ? ((($l3 === 0)) ? $l4 : 0) : $l4, $l3);
namespace\__storeI6432(0 + 1298840, $l5);
$__bloodpdfEngineG0 = ($l2 + 112) & 0xFFFFFFFF;
}
}
