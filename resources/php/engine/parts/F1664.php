<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1664 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineG0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l12 = 0;
$l13 = 0;
$l14 = 0;
$l15 = 0;
$l16 = 0;
$l17 = 0;
$l18 = 0;
$l19 = 0;
$l20 = 0;
$l7 = ($__bloodpdfEngineG0 - 144) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l7;
$t0 = namespace\__loadI328U($l6 + 3077);
F957::run(($l7 + 24) & 0xFFFFFFFF, $l3, $t0, ($l6 + 2336) & 0xFFFFFFFF);
$l8 = (namespace\__loadI64($l7 + 40));
namespace\__storeI64($l7 + 136, $l8);
namespace\__storeI64($l7 + 128, (namespace\__loadI64($l7 + 32)));
namespace\__storeI64($l7 + 120, (namespace\__loadI64($l7 + 24)));
$l3 = (namespace\__loadI328U($l6 + 3079));
$t5 = namespace\__loadF64($l6 + 2872);
F1368::run($l7, ($l7 + 120) & 0xFFFFFFFF, $l3, $t5);
$l9 = (namespace\__loadI64($l7 + 16));
namespace\__storeI64($l7 + 112, $l9);
namespace\__storeI64($l7 + 104, (namespace\__loadI64($l7 + 8)));
namespace\__storeI64($l7 + 96, (namespace\__loadI64($l7)));
if ((($l8 < 1))) { goto B38; }
namespace\f64(($l7 + 120) & 0xFFFFFFFF);
B38:
F1067::run(($l7 + 72) & 0xFFFFFFFF, ($l7 + 96) & 0xFFFFFFFF);
if ((($l9 < 1))) { goto B44; }
namespace\f64(($l7 + 96) & 0xFFFFFFFF);
B44:
namespace\__zero24($l7 + 48);
$l10 = (namespace\__loadI64($l7 + 80));
if ((($l10 !== 0))) { goto B53; }
if ((((namespace\__loadI64($l7 + 88)) === 0))) { goto B58; }
namespace\f80((namespace\__loadI6432U($l7 + 72)));
B58:
namespace\__zero24($l0);
goto B52;
B53:
if (((($l3 & 6) === 2))) { goto B72; }
$l11 = $l3 & 255;
$l12 = (int)(($l11 !== 1));
if ((($l11 === 5))) { goto B71; }
$l13 = 0;
$l14 = (namespace\__loadI32($l7 + 72));
if ((($l11 === 4))) { goto B70; }
F1670::run($l1, $l2, $l14, $l10, 0, $l10, $l4, $l5, $l6, 0, (int)((($l3 & 255) !== 1)), 1, 1, ($l7 + 48) & 0xFFFFFFFF);
if ((((namespace\__loadI64($l7 + 88)) === 0))) { goto B85; }
namespace\f80($l14);
B85:
namespace\__storeI64($l0 + 16, (namespace\__loadI64($l7 + 64)));
namespace\__storeI64($l0 + 8, (namespace\__loadI64($l7 + 56)));
namespace\__storeI64($l0, (namespace\__loadI64($l7 + 48)));
goto B52;
B72:
$l12 = (int)((($l3 & 255) !== 2));
B71:
$l13 = 1;
$l14 = (namespace\__loadI32($l7 + 72));
B70:
$l15 = (\is_int($v64 = $l10 + 1) ? $v64 : namespace\__add64($l10, 1));
$l16 = 1;
$l17 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l18 = (\is_int($v64 = $l17 + -1) ? $v64 : namespace\__add64($l17, -1));
$l19 = namespace\__sub64($l17, (((($l10 ^ \PHP_INT_MIN) < ($l17 ^ \PHP_INT_MIN))) ? $l17 : $l10));
$l3 = ($l14 + (((($l17 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$l8 = $l10;
$l9 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l18 === $l8))) { goto B120; }
$l20 = (int)(($l17 === $l8));
if ((($l20 === 0))) { goto B119; }
$l8 = $l15;
$l9 = $l10;
goto B116;
B120:
if ((((namespace\__loadI64($l7 + 88)) === 0))) { goto B130; }
namespace\f80($l14);
B130:
namespace\__storeI64($l0 + 16, (namespace\__loadI64($l7 + 64)));
namespace\__storeI64($l0 + 8, (namespace\__loadI64($l7 + 56)));
namespace\__storeI64($l0, (namespace\__loadI64($l7 + 48)));
goto B52;
B119:
if (((((\is_int($v64 = $l19 + $l9) ? $v64 : namespace\__add64($l19, $l9))) === 0))) { goto B115; }
$l8 = (\is_int($v64 = $l8 + -1) ? $v64 : namespace\__add64($l8, -1));
$l9 = (\is_int($v64 = $l9 + 1) ? $v64 : namespace\__add64($l9, 1));
$l11 = (namespace\__loadI32($l3));
$l3 = ($l3 + 4) & 0xFFFFFFFF;
if ((($l11 !== 10))) { continue 1; }
break;
}
$l8 = (\is_int($v64 = $l17 + $l9) ? $v64 : namespace\__add64($l17, $l9));
$l9 = (\is_int($v64 = $l8 + -1) ? $v64 : namespace\__add64($l8, -1));
B116:
F1670::run($l1, $l2, $l14, $l10, $l17, $l9, $l4, $l5, $l6, $l13, $l12, $l20, $l16, ($l7 + 48) & 0xFFFFFFFF);
$l16 = 0;
$l17 = $l8;
continue 1;
B115:
break;
}
namespace\f48(1978060233, 106);
namespace\__trap();
B52:
$__bloodpdfEngineG0 = ($l7 + 144) & 0xFFFFFFFF;
}
}
