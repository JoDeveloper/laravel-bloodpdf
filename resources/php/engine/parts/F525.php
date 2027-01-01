<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F525 {
public static function run($l0, $l1) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l7 = 0;
$l2 = ($__bloodpdfEngineG0 - 624) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l2;
$l3 = (namespace\__loadI64($l1 + 16));
$l4 = (namespace\__loadI64($l1 + 8));
$l5 = $l4;
$l6 = (namespace\__loadI32($l1));
$l1 = $l6;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l5 === 0))) { goto B14; }
namespace\__copy($__bloodpdfEngineM, $l2, $l1, 624);
if ((($l3 !== 0))) { goto B20; }
F1866::run($l2);
B20:
F60::run($l0, $l2);
$l5 = (\is_int($v64 = $l5 + -1) ? $v64 : namespace\__add64($l5, -1));
$l1 = ($l1 + 624) & 0xFFFFFFFF;
continue 1;
}
B14:
$l5 = (namespace\__loadI64(0 + 1298840));
$l7 = $l5 & 4294967295;
namespace\__storeI64(0 + 1298840, ((($l7 === 4294967295)) ? 4294967295 : ((\is_int($v64 = $l7 + 1) ? $v64 : namespace\__add64($l7, 1)))) | ($l5 & -4294967296));
F351::run($l6, ($l6) ? ((($l3 === 0)) ? $l4 : 0) : $l4, $l3);
namespace\__storeI6432(0 + 1298840, $l5);
$__bloodpdfEngineG0 = ($l2 + 624) & 0xFFFFFFFF;
}
}
