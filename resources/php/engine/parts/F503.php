<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F503 {
public static function run($l0, $l1) {
global $__bloodpdfEngineG0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l2 = ($__bloodpdfEngineG0 - 32) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l2;
$l3 = (namespace\__loadI64($l1));
$t1 = namespace\__loadI64($l0 + 216);
if ((!(($l3 ^ \PHP_INT_MIN) < ($t1 ^ \PHP_INT_MIN)))) { goto B9; }
if (((((int)(($l3 === 0))) === 0))) { goto B20; }
if ((((namespace\__loadI64($l0 + 8)) === 0))) { goto B19; }
F1966::run($l0, 1);
$l4 = (namespace\__loadI64($l0 + 8));
if ((($l4 === 0))) { goto B18; }
$l5 = (namespace\__loadI32($l0));
if ((((namespace\__loadI64($l0 + 16)) !== 0))) { goto B33; }
namespace\__store24($l2 + 8, 0, $l4, $l5);
F107::run(($l2 + 8) & 0xFFFFFFFF, $l4, $l4, 3449520645);
$l5 = (namespace\__loadI32($l2 + 8));
$l4 = (namespace\__loadI64($l2 + 16));
namespace\__store24($l0, (namespace\__loadI64($l2 + 24)), $l4, $l5);
B33:
if ((((namespace\__loadI64($l5 + 8)) === 0))) { goto B15; }
namespace\__storeI64($l5 + 8, 0);
goto B15;
B20:
$l6 = (\is_int($v64 = $l3 + -1) ? $v64 : namespace\__add64($l3, -1));
$l4 = (($l6 >> 9) & 36028797018963967);
F1966::run($l0, (\is_int($v64 = $l4 + 1) ? $v64 : namespace\__add64($l4, 1)));
$l7 = (namespace\__loadI64($l0 + 8));
if ((!(($l4 ^ \PHP_INT_MIN) < ($l7 ^ \PHP_INT_MIN)))) { goto B17; }
$l6 = namespace\__sub64($l3, ($l6 & -512));
if (((($l3 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN)))) { goto B16; }
$l5 = (namespace\__loadI32($l0));
$l8 = ($l4 & 0xFFFFFFFF);
if ((((namespace\__loadI64($l0 + 16)) !== 0))) { goto B71; }
namespace\__store24($l2 + 8, 0, $l7, $l5);
F107::run(($l2 + 8) & 0xFFFFFFFF, $l7, $l7, 3449520645);
$l5 = (namespace\__loadI32($l2 + 8));
$l4 = (namespace\__loadI64($l2 + 16));
namespace\__store24($l0, (namespace\__loadI64($l2 + 24)), $l4, $l5);
B71:
$l5 = ((($l5 + ((($l8 * 24) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF;
$t25 = namespace\__loadI64($l5);
if ((!(($l6 ^ \PHP_INT_MIN) < ($t25 ^ \PHP_INT_MIN)))) { goto B15; }
namespace\__storeI64($l5, $l6);
goto B15;
B19:
F1966::run($l0, 0);
goto B15;
B18:
namespace\f48(1724760322, 38);
namespace\__trap();
B17:
namespace\f48(1724760322, 53);
namespace\__trap();
B16:
namespace\f45(1724760322, 59);
namespace\__trap();
B15:
namespace\__storeI64($l0 + 216, $l3);
B9:
$l3 = (namespace\__loadI64($l1 + 8));
$t28 = namespace\__loadI64($l0 + 224);
if ((!(($l3 ^ \PHP_INT_MIN) < ($t28 ^ \PHP_INT_MIN)))) { goto B119; }
$l5 = (int)(($l3 === 0));
if ((($l5 === 0))) { goto B126; }
if ((((namespace\__loadI64($l0 + 32)) === 0))) { goto B126; }
F1967::run(($l0 + 24) & 0xFFFFFFFF, 1);
$l4 = (namespace\__loadI64($l0 + 32));
if ((($l4 === 0))) { goto B134; }
$l5 = (namespace\__loadI32($l0 + 24));
if ((((namespace\__loadI64($l0 + 40)) !== 0))) { goto B141; }
namespace\__store24($l2 + 8, 0, $l4, $l5);
F1319::run(($l2 + 8) & 0xFFFFFFFF, $l4, $l4, 3449520645);
$l5 = (namespace\__loadI32($l2 + 8));
$l4 = (namespace\__loadI64($l2 + 16));
namespace\__store24($l0 + 24, (namespace\__loadI64($l2 + 24)), $l4, $l5);
B141:
if ((((namespace\__loadI64($l5 + 8)) === 0))) { goto B125; }
namespace\__storeI64($l5 + 8, 0);
goto B125;
B134:
namespace\f48(1724760322, 111);
namespace\__trap();
B126:
$l6 = (\is_int($v64 = $l3 + -1) ? $v64 : namespace\__add64($l3, -1));
$l4 = (($l6 >> 13) & 2251799813685247);
F1967::run(($l0 + 24) & 0xFFFFFFFF, ($l5) ? 0 : ((\is_int($v64 = $l4 + 1) ? $v64 : namespace\__add64($l4, 1))));
if (($l5)) { goto B125; }
$l7 = (namespace\__loadI64($l0 + 32));
if ((!(($l4 ^ \PHP_INT_MIN) < ($l7 ^ \PHP_INT_MIN)))) { goto B118; }
$l6 = namespace\__sub64($l3, ($l6 & -8192));
if (((($l3 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN)))) { goto B117; }
$l5 = (namespace\__loadI32($l0 + 24));
$l8 = ($l4 & 0xFFFFFFFF);
if ((((namespace\__loadI64($l0 + 40)) !== 0))) { goto B184; }
namespace\__store24($l2 + 8, 0, $l7, $l5);
F1319::run(($l2 + 8) & 0xFFFFFFFF, $l7, $l7, 3449520645);
$l5 = (namespace\__loadI32($l2 + 8));
$l4 = (namespace\__loadI64($l2 + 16));
namespace\__store24($l0 + 24, (namespace\__loadI64($l2 + 24)), $l4, $l5);
B184:
$l5 = ($l5 + ((($l8 * 24) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$t53 = namespace\__loadI64($l5 + 8);
if ((!(($l6 ^ \PHP_INT_MIN) < ($t53 ^ \PHP_INT_MIN)))) { goto B125; }
namespace\__storeI64($l5 + 8, $l6);
B125:
namespace\__storeI64($l0 + 224, $l3);
B119:
$l3 = (namespace\__loadI64($l1 + 16));
$t56 = namespace\__loadI64($l0 + 232);
if ((!(($l3 ^ \PHP_INT_MIN) < ($t56 ^ \PHP_INT_MIN)))) { goto B113; }
$l5 = (int)(($l3 === 0));
if ((($l5 === 0))) { goto B115; }
if ((((namespace\__loadI64($l0 + 56)) === 0))) { goto B115; }
F1968::run(($l0 + 48) & 0xFFFFFFFF, 1);
$l4 = (namespace\__loadI64($l0 + 56));
if ((($l4 === 0))) { goto B116; }
$l5 = (namespace\__loadI32($l0 + 48));
if ((((namespace\__loadI64($l0 + 64)) !== 0))) { goto B229; }
namespace\__store24($l2 + 8, 0, $l4, $l5);
F1340::run(($l2 + 8) & 0xFFFFFFFF, $l4, $l4, 3449520645);
$l5 = (namespace\__loadI32($l2 + 8));
$l4 = (namespace\__loadI64($l2 + 16));
namespace\__store24($l0 + 48, (namespace\__loadI64($l2 + 24)), $l4, $l5);
B229:
if ((((namespace\__loadI64($l5 + 8)) === 0))) { goto B114; }
namespace\__storeI64($l5 + 8, 0);
goto B114;
B118:
namespace\f48(1724760322, 126);
namespace\__trap();
B117:
namespace\f45(1724760322, 132);
namespace\__trap();
B116:
namespace\f48(1724760322, 184);
namespace\__trap();
B115:
$l6 = (\is_int($v64 = $l3 + -1) ? $v64 : namespace\__add64($l3, -1));
$l4 = (($l6 >> 11) & 9007199254740991);
F1968::run(($l0 + 48) & 0xFFFFFFFF, ($l5) ? 0 : ((\is_int($v64 = $l4 + 1) ? $v64 : namespace\__add64($l4, 1))));
if (($l5)) { goto B114; }
$l7 = (namespace\__loadI64($l0 + 56));
if ((!(($l4 ^ \PHP_INT_MIN) < ($l7 ^ \PHP_INT_MIN)))) { goto B112; }
$l6 = namespace\__sub64($l3, ($l6 & -2048));
if (((($l3 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN)))) { goto B111; }
$l5 = (namespace\__loadI32($l0 + 48));
$l8 = ($l4 & 0xFFFFFFFF);
if ((((namespace\__loadI64($l0 + 64)) !== 0))) { goto B278; }
namespace\__store24($l2 + 8, 0, $l7, $l5);
F1340::run(($l2 + 8) & 0xFFFFFFFF, $l7, $l7, 3449520645);
$l5 = (namespace\__loadI32($l2 + 8));
$l4 = (namespace\__loadI64($l2 + 16));
namespace\__store24($l0 + 48, (namespace\__loadI64($l2 + 24)), $l4, $l5);
B278:
$l5 = ((($l5 + ((($l8 * 24) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF;
$t81 = namespace\__loadI64($l5);
if ((!(($l6 ^ \PHP_INT_MIN) < ($t81 ^ \PHP_INT_MIN)))) { goto B114; }
namespace\__storeI64($l5, $l6);
B114:
namespace\__storeI64($l0 + 232, $l3);
B113:
$l3 = (namespace\__loadI64($l1 + 24));
$t84 = namespace\__loadI64($l0 + 80);
if ((!(($l3 ^ \PHP_INT_MIN) < ($t84 ^ \PHP_INT_MIN)))) { goto B305; }
namespace\__storeI64($l0 + 80, $l3);
B305:
$l3 = (namespace\__loadI64($l1 + 32));
$t87 = namespace\__loadI64($l0 + 104);
if ((!(($l3 ^ \PHP_INT_MIN) < ($t87 ^ \PHP_INT_MIN)))) { goto B313; }
namespace\__storeI64($l0 + 104, $l3);
B313:
$l3 = (namespace\__loadI64($l1 + 40));
$t90 = namespace\__loadI64($l0 + 128);
if ((!(($l3 ^ \PHP_INT_MIN) < ($t90 ^ \PHP_INT_MIN)))) { goto B321; }
namespace\__storeI64($l0 + 128, $l3);
B321:
$l3 = (namespace\__loadI64($l1 + 48));
$t93 = namespace\__loadI64($l0 + 152);
if ((!(($l3 ^ \PHP_INT_MIN) < ($t93 ^ \PHP_INT_MIN)))) { goto B329; }
namespace\__storeI64($l0 + 152, $l3);
B329:
$__bloodpdfEngineG0 = ($l2 + 32) & 0xFFFFFFFF;
return;
B112:
namespace\f48(1724760322, 199);
namespace\__trap();
B111:
namespace\f45(1724760322, 205);
namespace\__trap();
}
}
