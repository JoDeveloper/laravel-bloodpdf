<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1280 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8, $l9) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l11 = 0;
$l12 = 0;
$l13 = 0;
$l14 = 0;
$l15 = 0;
$l16 = 0;
$l10 = ($__bloodpdfEngineG0 - 384) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l10;
namespace\__zero24($l10 + 312);
namespace\__storeI64($l10 + 304, 0);
$l11 = 0;
$l12 = 0;
if ((($l9 === 0))) { goto B17; }
namespace\f73(($l10 + 32) & 0xFFFFFFFF, 0, 0, 0, 40, $l9, 0, 800864549);
$l11 = (namespace\__loadI32($l10 + 32));
$l12 = (namespace\__loadI64($l10 + 48));
B17:
namespace\__store24($l10 + 360, $l12, 0, $l11);
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l9 === 0))) { goto B30; }
$l9 = (\is_int($v64 = $l9 + -1) ? $v64 : namespace\__add64($l9, -1));
F1004::run(($l10 + 360) & 0xFFFFFFFF, $l8);
$l8 = ($l8 + 40) & 0xFFFFFFFF;
continue 1;
}
B30:
namespace\__zero24($l10 + 336);
F1258::run(($l10 + 304) & 0xFFFFFFFF, $l1, $l2, $l3, $l4, $l5, $l6, 0.0, -1.0, 0, $l7, 0, 0, ($l10 + 360) & 0xFFFFFFFF, ($l10 + 336) & 0xFFFFFFFF);
if ((((namespace\__loadI64($l10 + 376)) === 0))) { goto B45; }
namespace\f80((namespace\__loadI6432U($l10 + 360)));
B45:
$l6 = (namespace\__loadF64($l10 + 328));
$l13 = (namespace\__loadI64($l10 + 320));
$l12 = (namespace\__loadI64($l10 + 312));
$l11 = (namespace\__loadI32($l10 + 304));
$l14 = (namespace\__loadI64($l10 + 344));
if ((($l14 === 0))) { goto B61; }
namespace\f73(($l10 + 8) & 0xFFFFFFFF, 0, 0, 0, 112, (\is_int($v64 = $l14 + $l12) ? $v64 : namespace\__add64($l14, $l12)), 0, 800864549);
namespace\__storeI64($l10 + 288, 0);
namespace\__storeI32($l10 + 284, 0);
namespace\__storeI64($l10 + 296, (namespace\__loadI64($l10 + 24)));
namespace\__storeI6432($l10 + 280, (namespace\__loadI64($l10 + 8)));
$l15 = (namespace\__loadI64($l10 + 352));
$l9 = $l14;
$l7 = (namespace\__loadI32($l10 + 336));
$l8 = $l7;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l9 === 0))) { goto B79; }
namespace\__copy($__bloodpdfEngineM, ($l10 + 168) & 0xFFFFFFFF, $l8, 112);
$l9 = (\is_int($v64 = $l9 + -1) ? $v64 : namespace\__add64($l9, -1));
$l8 = ($l8 + 112) & 0xFFFFFFFF;
namespace\f145(($l10 + 280) & 0xFFFFFFFF, ($l10 + 168) & 0xFFFFFFFF);
continue 1;
}
B79:
$l9 = (namespace\__loadI64(0 + 1299352));
$l16 = $l9 & 4294967295;
namespace\__storeI64(0 + 1299352, ((($l16 === 4294967295)) ? 4294967295 : ((\is_int($v64 = $l16 + 1) ? $v64 : namespace\__add64($l16, 1)))) | ($l9 & -4294967296));
namespace\f150($l7, ($l7) ? ((($l15 === 0)) ? $l14 : 0) : $l14, $l15);
namespace\__storeI6432(0 + 1299352, $l9);
$l9 = $l12;
$l8 = $l11;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l9 === 0))) { goto B99; }
namespace\__copy($__bloodpdfEngineM, ($l10 + 56) & 0xFFFFFFFF, $l8, 112);
$l9 = (\is_int($v64 = $l9 + -1) ? $v64 : namespace\__add64($l9, -1));
$l8 = ($l8 + 112) & 0xFFFFFFFF;
namespace\f145(($l10 + 280) & 0xFFFFFFFF, ($l10 + 56) & 0xFFFFFFFF);
continue 1;
}
B99:
$l9 = (namespace\__loadI64(0 + 1299352));
$l14 = $l9 & 4294967295;
namespace\__storeI64(0 + 1299352, ((($l14 === 4294967295)) ? 4294967295 : ((\is_int($v64 = $l14 + 1) ? $v64 : namespace\__add64($l14, 1)))) | ($l9 & -4294967296));
namespace\f150($l11, ($l11) ? ((($l13 === 0)) ? $l12 : 0) : $l12, $l13);
namespace\__storeI6432(0 + 1299352, $l9);
namespace\__storeI64($l0, (namespace\__loadI64($l10 + 280)));
namespace\__storeI64($l0 + 8, (namespace\__loadI64($l10 + 288)));
namespace\__storeI64($l0 + 16, (namespace\__loadI64($l10 + 296)));
goto B60;
B61:
$l8 = (namespace\__loadI32($l10 + 308));
$t25 = namespace\__loadI32($l10 + 336);
$t26 = namespace\__loadI64($l10 + 352);
namespace\f150($t25, 0, $t26);
namespace\__storeI64($l0 + 16, $l13);
namespace\__storeI64($l0 + 8, $l12);
namespace\__storeI32($l0 + 4, $l8);
namespace\__storeI32($l0, $l11);
B60:
namespace\__storeF64($l0 + 24, $l6);
$__bloodpdfEngineG0 = ($l10 + 384) & 0xFFFFFFFF;
}
}
