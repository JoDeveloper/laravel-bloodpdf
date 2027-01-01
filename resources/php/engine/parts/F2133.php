<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2133 {
public static function run($l0, $l1, $l2, $l3, $l4) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l5 = ($__bloodpdfEngineG0 - 112) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l5;
$l6 = ($l4 + 1) & 0xFFFFFFFF;
$l7 = ($l5 + 40) & 0xFFFFFFFF;
$l8 = ($l1 & 0xFFFFFFFF);
$l9 = (namespace\__loadI64($l2 + 16));
$l10 = (int)(($l4 > 15));
$l11 = (namespace\__loadI64($l2 + 8));
$l12 = $l11;
$l13 = (namespace\__loadI32($l2));
$l2 = $l13;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l12 === 0))) { goto B22; }
namespace\__copy($__bloodpdfEngineM, ($l5 + 8) & 0xFFFFFFFF, $l2, 104);
if ((($l9 !== 0))) { goto B26; }
F331::run(($l5 + 8) & 0xFFFFFFFF);
B26:
$l4 = (namespace\__loadI32($l5 + 92));
if ((($l4 >= $l8))) { goto B21; }
if (($l10)) { goto B20; }
if (((namespace\__loadI328U((((($l0 + ((($l4 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 3095) & 0xFFFFFFFF))) & 1)) { goto B20; }
if (((namespace\__loadI328U($l5 + 110)) & 255)) { goto B20; }
if (((((F2132::run(($l5 + 8) & 0xFFFFFFFF, $l0, $l1, 0)) & 1) === 0))) { goto B20; }
namespace\f538(0, 0, 0);
F2133::run($l0, $l1, $l7, $l3, $l6);
goto B19;
B22:
$l12 = (namespace\__loadI64(0 + 1298840));
$l1 = $l12 & 4294967295;
namespace\__storeI64(0 + 1298840, ((($l1 === 4294967295)) ? 4294967295 : ((\is_int($v64 = $l1 + 1) ? $v64 : namespace\__add64($l1, 1)))) | ($l12 & -4294967296));
namespace\f154($l13, ($l13) ? ((($l9 === 0)) ? $l11 : 0) : $l11, $l9);
namespace\__storeI6432(0 + 1298840, $l12);
$__bloodpdfEngineG0 = ($l5 + 112) & 0xFFFFFFFF;
return;
B21:
namespace\f48(1801182449, 3);
namespace\__trap();
B20:
namespace\f114($l3, ($l5 + 8) & 0xFFFFFFFF);
B19:
$l12 = (\is_int($v64 = $l12 + -1) ? $v64 : namespace\__add64($l12, -1));
$l2 = ($l2 + 104) & 0xFFFFFFFF;
continue 1;
}
}
}
