<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2582 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8, $l9, $l10, $l11) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l13 = 0;
$l14 = 0.0;
$l15 = 0;
$l16 = 0;
$l17 = 0;
$l18 = 0;
$l19 = 0;
$l12 = ($__bloodpdfEngineG0 - 880) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l12;
$t0 = namespace\__loadF64($l5 + 440);
F1938::run(($l12 + 848) & 0xFFFFFFFF, $l1, $l2, $l3, $l6, $l7, $t0, $l8, 0);
if (((F2583::run($l1, $l2, $l8, 0)) & 1)) { goto B15; }
namespace\__storeI64($l0 + 24, (namespace\__loadI64($l12 + 872)));
namespace\__storeI64($l0 + 16, (namespace\__loadI64($l12 + 864)));
namespace\__storeI64($l0 + 8, (namespace\__loadI64($l12 + 856)));
namespace\__storeI64($l0, (namespace\__loadI64($l12 + 848)));
goto B14;
B15:
F944::run(($l12 + 792) & 0xFFFFFFFF, $l5);
if ((((namespace\__loadI328U($l12 + 792)) === 1))) { goto B30; }
namespace\__storeI64($l0 + 24, (namespace\__loadI64($l12 + 872)));
namespace\__storeI64($l0 + 16, (namespace\__loadI64($l12 + 864)));
namespace\__storeI64($l0 + 8, (namespace\__loadI64($l12 + 856)));
namespace\__storeI64($l0, (namespace\__loadI64($l12 + 848)));
goto B14;
B30:
namespace\__copy($__bloodpdfEngineM, ($l12 + 744) & 0xFFFFFFFF, ((($l12 + 792) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF, 48);
$l13 = (namespace\__loadI64($l8 + 360));
namespace\__storeI64($l8 + 360, (namespace\__loadI64($l8 + 380)));
F2259::run(($l12 + 248) & 0xFFFFFFFF, $l4);
$l14 = (namespace\__loadF64($l1 + 264));
F2573::run(($l12 + 248) & 0xFFFFFFFF, 1240968, 1241136, 0.0, $l14);
F2573::run(($l12 + 248) & 0xFFFFFFFF, 1241112, 1241136, 0.0, $l14);
namespace\__storeI328($l12 + 739, 1);
namespace\__storeI328($l12 + 733, 1);
$l15 = 0;
namespace\__storeI64($l12 + 224, 0);
namespace\__storeI64($l12 + 232, 0);
namespace\__storeI64($l12 + 240, 0);
F2258::run($l1, $l2, ($l12 + 248) & 0xFFFFFFFF, $l6, $l7, $l8, $l9, $l10, $l11, ($l12 + 224) & 0xFFFFFFFF);
F1644::run(($l12 + 248) & 0xFFFFFFFF);
namespace\__storeI64($l8 + 380, (namespace\__loadI64($l8 + 360)));
namespace\__storeI64($l8 + 360, $l13);
$l7 = (namespace\__loadF64($l12 + 872));
$l6 = (namespace\__loadF64($l12 + 864));
namespace\f70(($l12 + 8) & 0xFFFFFFFF, 0, 0, 0, 48, 686633437);
$l13 = (namespace\__loadI64($l12 + 16));
$l8 = (namespace\__loadI32($l12 + 8));
namespace\__copy($__bloodpdfEngineM, $l8, ($l12 + 744) & 0xFFFFFFFF, 48);
namespace\__storeI64($l12 + 216, $l13);
namespace\__storeI64($l12 + 208, 1);
$l5 = 0;
namespace\__storeI32($l12 + 204, 0);
namespace\__storeI32($l12 + 200, $l8);
$l3 = ((int)(($l6 > (0.0)))) | ((int)(($l7 > (0.0))));
$l16 = (namespace\__loadI64($l12 + 240));
$l17 = (namespace\__loadI64($l12 + 232));
$l2 = (namespace\__loadI32($l12 + 224));
$l13 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l8 = ($l2 + (namespace\__mul32((($l13 & 0xFFFFFFFF)), 624))) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l17 === $l13))) { goto B100; }
$l1 = (namespace\__loadI328U($l8));
$t26 = ($l1 + 4294967294) & 0xFFFFFFFF;
if ($t26 === 0) { goto B98; } elseif ($t26 === 1) { goto B97; } else { goto B103; }
B103:
if ((($l1 === 11))) { goto B96; }
if ((($l1 !== 25))) { goto B93; }
$t29 = namespace\__loadI32($l8 + 288);
$t30 = namespace\__loadF64($l8 + 240);
$l7 = (F110::run($l11, $t29, $t30));
$t32 = namespace\__loadF64($l8 + 224);
$t33 = namespace\__loadF64($l8 + 232);
$t34 = namespace\__loadF64($l8 + 264);
$t35 = namespace\__loadI32($l8 + 288);
$t36 = namespace\__loadF64($l8 + 240);
$t37 = F111::run($l11, $t35, $t36);
F1638::run(($l12 + 176) & 0xFFFFFFFF, $t32, $t33 - $l7, $t34, $l7 - $t37, 0.0, 0.0);
$l18 = (namespace\__loadI64($l12 + 208));
$l19 = (\is_int($v64 = $l18 + -1) ? $v64 : namespace\__add64($l18, -1));
if ((!(($l18 ^ \PHP_INT_MIN) < ($l19 ^ \PHP_INT_MIN)))) { goto B99; }
namespace\f45(343316718, 190);
namespace\__trap();
B100:
F300::run($l2, $l17, $l16);
if ((((namespace\__loadI64($l12 + 216)) === 0))) { goto B133; }
namespace\f80((namespace\__loadI6432U($l12 + 200)));
B133:
namespace\__storeI64($l0 + 24, (namespace\__loadI64($l12 + 872)));
namespace\__storeI64($l0 + 16, (namespace\__loadI64($l12 + 864)));
namespace\__storeI64($l0 + 8, (namespace\__loadI64($l12 + 856)));
namespace\__storeI64($l0, (namespace\__loadI64($l12 + 848)));
if ((($l15 === 0))) { goto B14; }
namespace\f80($l5);
goto B14;
B99:
$l8 = (namespace\__loadI32($l12 + 176));
$l18 = (namespace\__loadI64($l12 + 184));
$t50 = namespace\__loadI32($l12 + 200);
F1642::run(($l12 + 24) & 0xFFFFFFFF, (($l18 === 0)) ? 1299584 : $l8, $l18, ($t50 + (namespace\__mul32((($l19 & 0xFFFFFFFF)), 48))) & 0xFFFFFFFF);
if ((((namespace\__loadI64($l12 + 192)) === 0))) { goto B159; }
namespace\f80($l8);
B159:
if ((($l15 === 0))) { goto B165; }
namespace\f80($l5);
B165:
$l13 = (\is_int($v64 = $l13 + 1) ? $v64 : namespace\__add64($l13, 1));
$l15 = (namespace\__loadI64($l12 + 40));
$l5 = (namespace\__loadI32($l12 + 24));
$l18 = (namespace\__loadI64($l12 + 32));
F1939::run(($l12 + 144) & 0xFFFFFFFF, (($l18 === 0)) ? 1299584 : $l5, $l18);
F1634::run(($l12 + 792) & 0xFFFFFFFF, ($l12 + 848) & 0xFFFFFFFF, ($l12 + 144) & 0xFFFFFFFF, $l3);
namespace\__storeI64($l12 + 872, (namespace\__loadI64($l12 + 816)));
namespace\__storeI64($l12 + 864, (namespace\__loadI64($l12 + 808)));
namespace\__storeI64($l12 + 856, (namespace\__loadI64($l12 + 800)));
namespace\__storeI64($l12 + 848, (namespace\__loadI64($l12 + 792)));
$l3 = 1;
continue 2;
B98:
$l18 = (namespace\__loadI64($l12 + 208));
$l19 = (\is_int($v64 = $l18 + -1) ? $v64 : namespace\__add64($l18, -1));
if ((!(($l18 ^ \PHP_INT_MIN) < ($l19 ^ \PHP_INT_MIN)))) { goto B94; }
namespace\f45(343316718, 125);
namespace\__trap();
B97:
$l18 = (namespace\__loadI64($l12 + 208));
if ((((1 ^ \PHP_INT_MIN) < ($l18 ^ \PHP_INT_MIN)))) { goto B95; }
goto B93;
B96:
$l18 = (namespace\__loadI64($l12 + 208));
$l19 = (\is_int($v64 = $l18 + -1) ? $v64 : namespace\__add64($l18, -1));
if ((!(($l18 ^ \PHP_INT_MIN) < ($l19 ^ \PHP_INT_MIN)))) { goto B204; }
namespace\f45(343316718, 142);
namespace\__trap();
B204:
$l1 = ((namespace\__loadI32($l12 + 200)) + (namespace\__mul32((($l19 & 0xFFFFFFFF)), 48))) & 0xFFFFFFFF;
F1504::run(($l12 + 48) & 0xFFFFFFFF, $l1, ($l8 + 8) & 0xFFFFFFFF);
if ((!(($l19 ^ \PHP_INT_MIN) < ($l18 ^ \PHP_INT_MIN)))) { goto B216; }
namespace\__copy($__bloodpdfEngineM, $l1, ($l12 + 48) & 0xFFFFFFFF, 48);
goto B93;
B216:
namespace\f48(343316718, 146);
namespace\__trap();
B95:
namespace\__storeI64($l12 + 208, (\is_int($v64 = $l18 + -1) ? $v64 : namespace\__add64($l18, -1)));
goto B93;
B94:
$t69 = namespace\__loadI32($l12 + 200);
namespace\__copy($__bloodpdfEngineM, ($l12 + 96) & 0xFFFFFFFF, ($t69 + (namespace\__mul32((($l19 & 0xFFFFFFFF)), 48))) & 0xFFFFFFFF, 48);
$t70 = namespace\f69(($l12 + 200) & 0xFFFFFFFF, 48, 686633437);
namespace\__copy($__bloodpdfEngineM, $t70, ($l12 + 96) & 0xFFFFFFFF, 48);
B93:
$l13 = (\is_int($v64 = $l13 + 1) ? $v64 : namespace\__add64($l13, 1));
$l8 = ($l8 + 624) & 0xFFFFFFFF;
continue 1;
}
break;
}
B14:
$__bloodpdfEngineG0 = ($l12 + 880) & 0xFFFFFFFF;
}
}
