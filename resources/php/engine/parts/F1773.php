<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1773 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8, $l9) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineG0;
$l14 = 0;
$l15 = 0;
$l16 = 0;
$l17 = 0;
$l18 = 0;
$l19 = 0;
$l20 = 0;
$l21 = 0;
$l22 = 0;
$l23 = 0;
$l24 = 0;
$l25 = 0;
$l26 = 0;
$l27 = 0;
$l28 = 0;
$l10 = ($__bloodpdfEngineG0 - 3248) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l10;
$l11 = 0;
$l12 = (namespace\__loadI64($l1 + 2432));
$l13 = $l3;
if ((!(($l13 ^ \PHP_INT_MIN) < ($l12 ^ \PHP_INT_MIN)))) { goto B21; }
$l11 = (namespace\__loadI32((((namespace\__loadI32($l1 + 2424)) + (($l3 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF)));
B21:
$l14 = (namespace\__loadI64($l1 + 736));
if ((!(($l11 ^ \PHP_INT_MIN) < ($l14 ^ \PHP_INT_MIN)))) { goto B39; }
$l15 = 1;
$l16 = (namespace\__loadI32($l1 + 728));
$l17 = ($l16 + ((($l11 * 3152) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l18 = (namespace\__loadI328U((($l17 + 3059) & 0xFFFFFFFF)));
if ((($l18 > 18))) { goto B33; }
if ((((((1 << ($l18 & 31)) & 0xFFFFFFFF) & 262159) === 0))) { goto B33; }
if ((((namespace\__loadI32($l17 + 3028)) > 1))) { goto B54; }
if (((namespace\__loadI328U((($l17 + 2304) & 0xFFFFFFFF))))) { goto B54; }
$l19 = (namespace\__loadI64($l1 + 2648));
goto B35;
B54:
$l20 = 0;
if ((($l18 !== 4))) { goto B66; }
$l20 = (int)(((namespace\__loadI328U((($l17 + 3094) & 0xFFFFFFFF))) > 1));
B66:
F1565::run(($l10 + 3224) & 0xFFFFFFFF, $l1, $l3);
$l21 = ($l14 & 0xFFFFFFFF);
$l22 = (namespace\__loadI32($l1 + 2424));
$l23 = (namespace\__loadI32($l1 + 2640));
$l19 = (namespace\__loadI64($l1 + 2648));
$l14 = 0;
$l24 = (namespace\__loadI64($l10 + 3232));
$l25 = (namespace\__loadI32($l10 + 3224));
$l18 = $l25;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l24 === $l14))) { goto B89; }
$l15 = (namespace\__loadI32($l18));
$l26 = $l15;
if (((($l26 ^ \PHP_INT_MIN) < ($l19 ^ \PHP_INT_MIN)))) { goto B88; }
namespace\f48(1721700073, 16);
namespace\__trap();
B89:
$l14 = $l24;
if ((((namespace\__loadI64($l10 + 3240)) !== 0))) { goto B37; }
$l15 = 1;
goto B34;
B88:
if ((((namespace\__loadI328U((($l23 + ((($l15 * 28) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 26)) !== 1))) { goto B108; }
$l27 = 0;
if ((!(($l26 ^ \PHP_INT_MIN) < ($l12 ^ \PHP_INT_MIN)))) { goto B113; }
$l27 = (namespace\__loadI32((($l22 + (($l15 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF)));
B113:
if ((($l27 >= $l21))) { goto B38; }
$l15 = ($l16 + ((($l27 * 3152) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l27 = (namespace\__loadI328U($l15 + 3060));
if (((($l27 & 6) === 2))) { goto B108; }
if ((((namespace\__loadI328U($l15 + 3059)) === 20))) { goto B108; }
$l28 = (namespace\__loadI328U((($l15 + 1512) & 0xFFFFFFFF)));
if ((($l28 === 2))) { goto B130; }
if ((($l28 !== 3))) { goto B135; }
if ((((namespace\__loadF64((($l15 + 1504) & 0xFFFFFFFF))) != (0.0)))) { goto B130; }
B135:
$l28 = (namespace\__loadI328U((($l15 + 1584) & 0xFFFFFFFF)));
if ((($l28 === 2))) { goto B130; }
if ((($l28 !== 3))) { goto B146; }
if ((((namespace\__loadF64((($l15 + 1576) & 0xFFFFFFFF))) != (0.0)))) { goto B130; }
B146:
$l28 = (namespace\__loadI328U((($l15 + 1608) & 0xFFFFFFFF)));
if ((($l28 === 2))) { goto B130; }
if ((($l28 !== 3))) { goto B157; }
if ((((namespace\__loadF64((($l15 + 1600) & 0xFFFFFFFF))) != (0.0)))) { goto B130; }
B157:
if (((namespace\__loadI328U($l15 + 336)))) { goto B130; }
if ((($l20 === 0))) { goto B129; }
$l28 = (namespace\__loadI328U((($l15 + 2064) & 0xFFFFFFFF)));
if ((($l28 === 2))) { goto B130; }
if ((($l28 !== 3))) { goto B129; }
if ((((namespace\__loadF64((($l15 + 2056) & 0xFFFFFFFF))) == (0.0)))) { goto B129; }
B130:
if ((((namespace\__loadI64($l10 + 3240)) === 0))) { goto B36; }
goto B37;
B129:
if ((($l27 !== 1))) { goto B108; }
$l27 = (namespace\__loadI328U((($l15 + 1392) & 0xFFFFFFFF)));
if ((($l27 === 2))) { goto B107; }
if ((($l27 !== 3))) { goto B190; }
if ((((namespace\__loadF64((($l15 + 1384) & 0xFFFFFFFF))) != (0.0)))) { goto B107; }
B190:
$l27 = (namespace\__loadI328U((($l15 + 1440) & 0xFFFFFFFF)));
if ((($l27 === 2))) { goto B107; }
if ((($l27 !== 3))) { goto B108; }
if ((((namespace\__loadF64((($l15 + 1432) & 0xFFFFFFFF))) != (0.0)))) { goto B107; }
B108:
$l14 = (\is_int($v64 = $l14 + 1) ? $v64 : namespace\__add64($l14, 1));
$l18 = ($l18 + 4) & 0xFFFFFFFF;
continue 1;
B107:
break;
}
if ((((namespace\__loadI64($l10 + 3240)) !== 0))) { goto B37; }
goto B36;
B39:
namespace\f48(2077555269, 6);
namespace\__trap();
B38:
namespace\f48(1721700073, 27);
namespace\__trap();
B37:
namespace\f80($l25);
B36:
$l15 = 1;
if ((!(($l14 ^ \PHP_INT_MIN) < ($l24 ^ \PHP_INT_MIN)))) { goto B34; }
B35:
F906::run($l10, ($l1 + 2496) & 0xFFFFFFFF, $l3);
$l14 = (namespace\__loadI64($l10 + 16));
namespace\__storeI64($l10 + 40, $l14);
namespace\__storeI64($l10 + 32, (namespace\__loadI64($l10 + 8)));
namespace\__storeI64($l10 + 24, (namespace\__loadI64($l10)));
if ((!(($l13 ^ \PHP_INT_MIN) < ($l19 ^ \PHP_INT_MIN)))) { goto B32; }
$t80 = namespace\__loadI328U((((namespace\__loadI32($l1 + 2640)) + ((($l3 * 28) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 27);
$l15 = (F1232::run(($l10 + 24) & 0xFFFFFFFF, $t80));
if ((($l14 < 1))) { goto B34; }
namespace\f64(($l10 + 24) & 0xFFFFFFFF);
B34:
$l18 = (namespace\__loadI328U((($l17 + 3059) & 0xFFFFFFFF)));
B33:
$l18 = $l18 & 255;
if ((($l18 > 7))) { goto B253; }
$l27 = 0;
if ((((1 << ($l18 & 31)) & 0xFFFFFFFF) & 208)) { goto B252; }
B253:
$l27 = (int)(($l18 !== 5));
if (((($l15 & $l27) === 0))) { goto B252; }
F952::run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8, $l9);
goto B251;
B252:
if (($l15 & 1)) { goto B268; }
namespace\__storeI328($l10 + 64, 0);
namespace\__storeI64($l10 + 56, 0);
namespace\__storeI64($l10 + 48, 0);
goto B267;
B268:
namespace\__storeI64($l10 + 64, (namespace\__loadI64($l9 + 16)));
namespace\__storeI64($l10 + 56, (namespace\__loadI64($l9 + 8)));
namespace\__storeI64($l10 + 48, (namespace\__loadI64($l9)));
B267:
$l15 = ($l1 + 472) & 0xFFFFFFFF;
$l23 = (namespace\__loadI32($l1 + 4904));
F953::run($l1, $l3, ($l10 + 48) & 0xFFFFFFFF);
$l18 = 0;
$t92 = namespace\__loadI64($l1 + 2432);
if ((!(($l13 ^ \PHP_INT_MIN) < ($t92 ^ \PHP_INT_MIN)))) { goto B288; }
$l18 = (namespace\__loadI32((((namespace\__loadI32($l1 + 2424)) + (($l3 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF)));
B288:
$t96 = namespace\__loadI32($l1 + 728);
$t97 = namespace\__loadI64($l1 + 736);
F554::run(($l10 + 72) & 0xFFFFFFFF, $t96, $t97, $l18);
$l14 = (namespace\__loadI64($l9 + 16));
namespace\__storeI64($l10 + 1656, $l14);
$l26 = (namespace\__loadI64($l9 + 8));
namespace\__storeI64($l10 + 1648, $l26);
$l24 = (namespace\__loadI64($l9));
namespace\__storeI64($l10 + 1640, $l24);
namespace\__storeI64($l10 + 1664, $l24);
namespace\__storeI64($l10 + 1672, $l26);
namespace\__storeI64($l10 + 1680, $l14);
$l18 = (F134::run($l15, ($l10 + 72) & 0xFFFFFFFF));
$l15 = (namespace\__loadI328U($l1 + 5005));
namespace\__storeI328($l1 + 5005, 1);
$l16 = (namespace\__loadI32($l1 + 4932));
if (($l27)) { goto B318; }
namespace\__storeI32($l1 + 4932, $l3);
B318:
F1774::run($l0, $l1, $l2, $l3, $l18, $l4, $l5, $l6, $l7, $l8);
namespace\__storeI32($l1 + 4932, $l16);
namespace\__storeI328($l1 + 5005, $l15);
namespace\__storeI32($l1 + 4904, $l23);
$l14 = (namespace\__loadI64($l1 + 2432));
if ((!(($l13 ^ \PHP_INT_MIN) < ($l14 ^ \PHP_INT_MIN)))) { goto B31; }
$l18 = (namespace\__loadI32($l1 + 2424));
if ((((namespace\__loadI64($l1 + 2440)) !== 0))) { goto B333; }
namespace\__store24($l10 + 3224, 0, $l14, $l18);
namespace\f579(($l10 + 3224) & 0xFFFFFFFF, $l14, $l14, 4155110539);
$l18 = (namespace\__loadI32($l10 + 3224));
$l14 = (namespace\__loadI64($l10 + 3232));
namespace\__store24($l1 + 2424, (namespace\__loadI64($l10 + 3240)), $l14, $l18);
B333:
namespace\__storeI32((($l18 + (($l3 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF), $l11);
B251:
$__bloodpdfEngineG0 = ($l10 + 3248) & 0xFFFFFFFF;
return;
B32:
namespace\f48(2077555269, 59);
namespace\__trap();
B31:
namespace\f48(2077555269, 173);
namespace\__trap();
}
}
