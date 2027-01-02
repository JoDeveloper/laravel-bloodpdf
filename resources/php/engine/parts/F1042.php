<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1042 {
public static function run($l0, $l1, $l2, $l3, $l4) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l12 = 0;
$l13 = 0;
$l14 = 0;
$l15 = 0;
$l16 = 0;
$l5 = ($__bloodpdfEngineG0 - 6624) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l5;
$l6 = (namespace\__loadI64($l0 + 736));
if ((!(($l1 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN)))) { goto B15; }
$l7 = (namespace\__loadI32($l0 + 728));
$l8 = ($l7 + ((($l1 * 3152) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l9 = (namespace\__loadI64((($l8 + 1336) & 0xFFFFFFFF)));
if ((($l9 === 0))) { goto B20; }
$l10 = ($l0 + 472) & 0xFFFFFFFF;
$l9 = (\is_int($v64 = $l9 + 1) ? $v64 : namespace\__add64($l9, 1));
$l11 = 4294967240;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l9 = (\is_int($v64 = $l9 + -1) ? $v64 : namespace\__add64($l9, -1));
if ((($l9 === 0))) { goto B20; }
$t6 = namespace\__loadI32($l8 + 1328);
$l11 = ($l11 + 80) & 0xFFFFFFFF;
if (((namespace\f325(($t6 + $l11) & 0xFFFFFFFF, 1219696)) & 1)) { continue 1; }
break;
}
F554::run(($l5 + 3472) & 0xFFFFFFFF, $l7, $l6, $l1);
$l12 = (namespace\__loadI32($l5 + 4800));
namespace\__storeI64($l5 + 4800, 0);
$l13 = (namespace\__loadI64($l5 + 4808));
namespace\__storeI64($l5 + 4808, 0);
$l6 = (namespace\__loadI64($l5 + 4816));
namespace\__storeI64($l5 + 4816, 0);
$l7 = ($l5 + 4824) & 0xFFFFFFFF;
$l14 = ($l5 + 3416) & 0xFFFFFFFF;
$l15 = ($l5 + 4800) & 0xFFFFFFFF;
$l9 = $l13;
$l11 = $l12;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l9 === 0))) { goto B58; }
namespace\__copy($__bloodpdfEngineM, ($l5 + 3312) & 0xFFFFFFFF, $l11, 80);
if ((($l6 !== 0))) { goto B64; }
F963::run(($l5 + 3312) & 0xFFFFFFFF);
B64:
namespace\__copy($__bloodpdfEngineM, ($l5 + 3392) & 0xFFFFFFFF, ($l5 + 3312) & 0xFFFFFFFF, 80);
$l8 = (namespace\f325($l14, 1219696)) & 1;
$l1 = ($l8) ? (($l5 + 3232) & 0xFFFFFFFF) : (($l5 + 3152) & 0xFFFFFFFF);
namespace\__copy($__bloodpdfEngineM, $l1, ($l5 + 3312) & 0xFFFFFFFF, 80);
$t15 = namespace\f69(($l8) ? $l15 : $l7, 80, 3644408341);
namespace\__copy($__bloodpdfEngineM, $t15, $l1, 80);
$l9 = (\is_int($v64 = $l9 + -1) ? $v64 : namespace\__add64($l9, -1));
$l11 = ($l11 + 80) & 0xFFFFFFFF;
continue 1;
}
B58:
$l9 = (namespace\__loadI64(0 + 1299352));
$l16 = $l9 & 4294967295;
namespace\__storeI64(0 + 1299352, ((($l16 === 4294967295)) ? 4294967295 : ((\is_int($v64 = $l16 + 1) ? $v64 : namespace\__add64($l16, 1)))) | ($l9 & -4294967296));
F965::run($l12, ($l12) ? ((($l6 === 0)) ? $l13 : 0) : $l13, $l6);
namespace\__storeI6432(0 + 1299352, $l9);
$t17 = namespace\__loadF64($l0 + 4840);
$t18 = namespace\__loadF64($l0 + 4848);
F1043::run(($l5 + 3472) & 0xFFFFFFFF, $l2, $l3, $l4, $t17, $t18);
namespace\__copy($__bloodpdfEngineM, $l5, ($l5 + 3472) & 0xFFFFFFFF, 3152);
$l1 = (F134::run($l10, $l5));
B20:
$__bloodpdfEngineG0 = ($l5 + 6624) & 0xFFFFFFFF;
$s0 = $l1;
return $s0;
B15:
namespace\f48(1822204170, 2);
namespace\__trap();
}
}
