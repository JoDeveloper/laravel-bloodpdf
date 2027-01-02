<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2279 {
public static function run($l0, $l1, $l2, $l3, $l4) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0.0;
$l12 = 0.0;
$l13 = 0.0;
$l14 = 0.0;
$l15 = 0;
$l16 = 0;
$l17 = 0;
$l5 = ($__bloodpdfEngineG0 - 1312) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l5;
if ((((namespace\__loadF64($l2 + 8)) != (0.0)))) { goto B19; }
if ((((namespace\__loadF64($l2 + 16)) != (0.0)))) { goto B19; }
$l6 = (namespace\__loadI32($l0));
$l7 = (namespace\__loadI64($l0 + 8));
F2262::run(($l5 + 632) & 0xFFFFFFFF, 0.0, 0.0, $l3, $l4, $l2);
$l8 = (namespace\__loadI32($l5 + 632));
$l9 = (namespace\__loadI64($l5 + 640));
F1939::run(($l5 + 688) & 0xFFFFFFFF, (($l9 === 0)) ? 1299584 : $l8, $l9);
$l9 = (\is_int($v64 = $l1 + 2) ? $v64 : namespace\__add64($l1, 2));
$l9 = namespace\__add64((((($l7 ^ \PHP_INT_MIN) < ($l9 ^ \PHP_INT_MIN))) ? $l9 : $l7), -1);
$l10 = ($l1 & 0xFFFFFFFF);
$l2 = (((($l7 === 0)) ? 1299584 : $l6) + ((($l10 * 624) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l4 = (namespace\__loadF64($l5 + 696));
$l11 = $l4 + (-1.0E-6);
$l3 = (namespace\__loadF64($l5 + 688));
$l12 = $l3 + (-1.0E-6);
$t10 = namespace\__loadF64($l5 + 712);
$l13 = ($l4 + $t10) + (1.0E-6);
$t11 = namespace\__loadF64($l5 + 704);
$l14 = ($l3 + $t11) + (1.0E-6);
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l9 = (\is_int($v64 = $l9 + -1) ? $v64 : namespace\__add64($l9, -1));
$l15 = (int)(($l1 === $l9));
if (($l15)) { goto B51; }
if ((((namespace\__loadI328U((($l2 + 1248) & 0xFFFFFFFF))) !== 24))) { goto B52; }
if (((namespace\__loadI328U((($l2 + 1861) & 0xFFFFFFFF))))) { goto B63; }
if (((namespace\__loadI328U((($l2 + 1656) & 0xFFFFFFFF))))) { goto B63; }
if ((((namespace\__loadI328U((($l2 + 1416) & 0xFFFFFFFF))) === 0))) { goto B62; }
B63:
if (((((int)(((namespace\__loadI64($l5 + 648)) === 0))) === 0))) { goto B50; }
goto B19;
B62:
$t23 = namespace\__loadI32((($l2 + 1776) & 0xFFFFFFFF));
$l16 = (namespace\__loadI64((($l2 + 1784) & 0xFFFFFFFF)));
F1939::run(($l5 + 656) & 0xFFFFFFFF, (($l16 === 0)) ? 1299584 : $t23, $l16);
$l4 = (namespace\__loadF64($l5 + 656));
if ((($l4 < $l12))) { goto B83; }
$l3 = (namespace\__loadF64($l5 + 664));
if ((($l3 < $l11))) { goto B83; }
$t29 = namespace\__loadF64($l5 + 672);
if (((($l4 + $t29) > $l14))) { goto B83; }
$l2 = ($l2 + 624) & 0xFFFFFFFF;
$t31 = namespace\__loadF64($l5 + 680);
if (((((int)((($l3 + $t31) > $l13))) === 0))) { continue 1; }
B83:
break;
}
if (((((int)(((namespace\__loadI64($l5 + 648)) === 0))) === 0))) { goto B50; }
goto B19;
B52:
if ((((namespace\__loadI64($l5 + 648)) === 0))) { goto B19; }
goto B50;
B51:
if ((((namespace\__loadI64($l5 + 648)) === 0))) { goto B18; }
B50:
namespace\f80($l8);
if (($l15)) { goto B18; }
B19:
F1482::run($l0);
goto B17;
B18:
$l8 = ($l6 + ((($l10 * 624) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l16 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l16 === 2))) { goto B17; }
if ((!(($l1 ^ \PHP_INT_MIN) < ($l7 ^ \PHP_INT_MIN)))) { goto B133; }
$l17 = (\is_int($v64 = $l7 + -1) ? $v64 : namespace\__add64($l7, -1));
$l9 = (\is_int($v64 = $l17 - $l1) ? $v64 : namespace\__sub64($l17, $l1));
if (((($l17 ^ \PHP_INT_MIN) < ($l9 ^ \PHP_INT_MIN)))) { goto B131; }
if ((($l9 === 0))) { goto B140; }
$l7 = (\is_int($v64 = $l7 - $l1) ? $v64 : namespace\__sub64($l7, $l1));
$l9 = (($l7 === 0)) ? $l7 : 1;
$l2 = $l8;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l7 === 1))) { goto B140; }
if ((($l7 === 0))) { goto B126; }
if ((($l9 === $l7))) { goto B125; }
namespace\__copy($__bloodpdfEngineM, ($l5 + 688) & 0xFFFFFFFF, $l2, 624);
$l15 = ($l2 + 624) & 0xFFFFFFFF;
namespace\__copy($__bloodpdfEngineM, $l2, $l15, 624);
namespace\__copy($__bloodpdfEngineM, $l15, ($l5 + 688) & 0xFFFFFFFF, 624);
$l7 = (\is_int($v64 = $l7 + -1) ? $v64 : namespace\__add64($l7, -1));
$l2 = $l15;
continue 1;
}
B140:
namespace\__storeI64($l0 + 8, $l17);
namespace\__copy($__bloodpdfEngineM, ($l5 + 8) & 0xFFFFFFFF, ($l6 + (namespace\__mul32((($l17 & 0xFFFFFFFF)), 624))) & 0xFFFFFFFF, 624);
$l7 = $l17;
goto B132;
B133:
namespace\__storeI328($l5 + 8, 2);
B132:
$l16 = (\is_int($v64 = $l16 + 1) ? $v64 : namespace\__add64($l16, 1));
F520::run(($l5 + 8) & 0xFFFFFFFF);
continue 1;
B131:
break;
}
namespace\f45(1044766713, 1);
namespace\__trap();
B126:
namespace\f48(1598755971, 0);
namespace\__trap();
B125:
namespace\f48(1598755971, 0);
namespace\__trap();
B17:
$__bloodpdfEngineG0 = ($l5 + 1312) & 0xFFFFFFFF;
}
}
