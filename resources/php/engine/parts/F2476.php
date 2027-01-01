<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2476 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8, $l9, $l10, $l11) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l13 = 0.0;
$l14 = 0.0;
$l15 = 0.0;
$l16 = 0.0;
$l17 = 0.0;
$l18 = 0.0;
$l19 = 0;
$l20 = 0.0;
$l21 = 0;
$l22 = 0;
$l23 = 0;
$l24 = 0;
$l25 = 0;
$l12 = ($__bloodpdfEngineG0 - 784) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l12;
$t0 = namespace\__loadF64($l5 + 440);
F1918::run(($l12 + 752) & 0xFFFFFFFF, $l1, $l2, $l3, $l6, $l7, $t0, $l8, 0);
if (((F2477::run($l1, $l2, $l8, 0)) & 1)) { goto B21; }
namespace\__storeI64($l0 + 24, (namespace\__loadI64($l12 + 776)));
namespace\__storeI64($l0 + 16, (namespace\__loadI64($l12 + 768)));
namespace\__storeI64($l0 + 8, (namespace\__loadI64($l12 + 760)));
namespace\__storeI64($l0, (namespace\__loadI64($l12 + 752)));
goto B20;
B21:
F906::run(($l12 + 696) & 0xFFFFFFFF, $l5);
if ((((namespace\__loadI328U($l12 + 696)) === 1))) { goto B36; }
namespace\__storeI64($l0 + 24, (namespace\__loadI64($l12 + 776)));
namespace\__storeI64($l0 + 16, (namespace\__loadI64($l12 + 768)));
namespace\__storeI64($l0 + 8, (namespace\__loadI64($l12 + 760)));
namespace\__storeI64($l0, (namespace\__loadI64($l12 + 752)));
goto B20;
B36:
$l13 = (namespace\__loadF64($l12 + 704));
$l14 = (namespace\__loadF64($l12 + 712));
$l15 = (namespace\__loadF64($l12 + 720));
$l16 = (namespace\__loadF64($l12 + 728));
$l17 = (namespace\__loadF64($l12 + 736));
$l18 = (namespace\__loadF64($l12 + 744));
$l19 = (namespace\__loadI64($l8 + 336));
namespace\__storeI64($l8 + 336, (namespace\__loadI64($l8 + 356)));
F2207::run(($l12 + 200) & 0xFFFFFFFF, $l4);
$l20 = (namespace\__loadF64($l1 + 264));
F2467::run(($l12 + 200) & 0xFFFFFFFF, 1240432, 1240600, 0.0, $l20);
F2467::run(($l12 + 200) & 0xFFFFFFFF, 1240576, 1240600, 0.0, $l20);
namespace\__storeI328($l12 + 691, 1);
namespace\__storeI328($l12 + 685, 1);
$l21 = 0;
namespace\__storeI64($l12 + 176, 0);
namespace\__storeI64($l12 + 184, 0);
namespace\__storeI64($l12 + 192, 0);
F2206::run($l1, $l2, ($l12 + 200) & 0xFFFFFFFF, $l6, $l7, $l8, $l9, $l10, $l11, ($l12 + 176) & 0xFFFFFFFF);
F1567::run(($l12 + 200) & 0xFFFFFFFF);
namespace\__storeI64($l8 + 356, (namespace\__loadI64($l8 + 336)));
namespace\__storeI64($l8 + 336, $l19);
$l7 = (namespace\__loadF64($l12 + 776));
$l6 = (namespace\__loadF64($l12 + 768));
namespace\f75(($l12 + 8) & 0xFFFFFFFF, 0, 0, 0, 48, 686633437);
$l19 = (namespace\__loadI64($l12 + 16));
$l8 = (namespace\__loadI32($l12 + 8));
namespace\__storeF64($l8 + 40, $l18);
namespace\__storeF64($l8 + 32, $l17);
namespace\__storeF64($l8 + 24, $l16);
namespace\__storeF64($l8 + 16, $l15);
namespace\__storeF64($l8 + 8, $l14);
namespace\__storeF64($l8, $l13);
namespace\__storeI64($l12 + 160, 1);
$l5 = 0;
namespace\__storeI32($l12 + 156, 0);
namespace\__storeI64($l12 + 168, $l19);
namespace\__storeI32($l12 + 152, $l8);
$l3 = ((int)(($l6 > (0.0)))) | ((int)(($l7 > (0.0))));
$l22 = (namespace\__loadI64($l12 + 192));
$l23 = (namespace\__loadI64($l12 + 184));
$l2 = (namespace\__loadI32($l12 + 176));
$l19 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l8 = ($l2 + (namespace\__mul32((($l19 & 0xFFFFFFFF)), 624))) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l23 === $l19))) { goto B122; }
$l1 = (namespace\__loadI328U($l8));
$t32 = ($l1 + 4294967294) & 0xFFFFFFFF;
if ($t32 === 0) { goto B120; } elseif ($t32 === 1) { goto B119; } else { goto B125; }
B125:
if ((($l1 === 11))) { goto B118; }
if ((($l1 !== 25))) { goto B115; }
$t35 = namespace\__loadI32($l8 + 288);
$t36 = namespace\__loadF64($l8 + 240);
$l7 = (F117::run($l11, $t35, $t36));
$t38 = namespace\__loadF64($l8 + 224);
$t39 = namespace\__loadF64($l8 + 232);
$t40 = namespace\__loadF64($l8 + 264);
$t41 = namespace\__loadI32($l8 + 288);
$t42 = namespace\__loadF64($l8 + 240);
$t43 = F118::run($l11, $t41, $t42);
F1561::run(($l12 + 128) & 0xFFFFFFFF, $t38, $t39 - $l7, $t40, $l7 - $t43, 0.0, 0.0);
$l24 = (namespace\__loadI64($l12 + 160));
$l25 = (\is_int($v64 = $l24 + -1) ? $v64 : namespace\__add64($l24, -1));
if ((!(($l24 ^ \PHP_INT_MIN) < ($l25 ^ \PHP_INT_MIN)))) { goto B121; }
namespace\f45(343316718, 190);
namespace\__trap();
B122:
F351::run($l2, $l23, $l22);
if ((((namespace\__loadI64($l12 + 168)) === 0))) { goto B155; }
namespace\f85((namespace\__loadI6432U($l12 + 152)));
B155:
namespace\__storeI64($l0 + 24, (namespace\__loadI64($l12 + 776)));
namespace\__storeI64($l0 + 16, (namespace\__loadI64($l12 + 768)));
namespace\__storeI64($l0 + 8, (namespace\__loadI64($l12 + 760)));
namespace\__storeI64($l0, (namespace\__loadI64($l12 + 752)));
if ((($l21 === 0))) { goto B20; }
namespace\f85($l5);
goto B20;
B121:
$l8 = (namespace\__loadI32($l12 + 128));
$l24 = (namespace\__loadI64($l12 + 136));
$t56 = namespace\__loadI32($l12 + 152);
F1565::run(($l12 + 24) & 0xFFFFFFFF, (($l24 === 0)) ? 1299072 : $l8, $l24, ($t56 + (namespace\__mul32((($l25 & 0xFFFFFFFF)), 48))) & 0xFFFFFFFF);
if ((((namespace\__loadI64($l12 + 144)) === 0))) { goto B181; }
namespace\f85($l8);
B181:
if ((($l21 === 0))) { goto B187; }
namespace\f85($l5);
B187:
$l19 = (\is_int($v64 = $l19 + 1) ? $v64 : namespace\__add64($l19, 1));
$l21 = (namespace\__loadI64($l12 + 40));
$l5 = (namespace\__loadI32($l12 + 24));
$l24 = (namespace\__loadI64($l12 + 32));
F1919::run(($l12 + 96) & 0xFFFFFFFF, (($l24 === 0)) ? 1299072 : $l5, $l24);
F1557::run(($l12 + 696) & 0xFFFFFFFF, ($l12 + 752) & 0xFFFFFFFF, ($l12 + 96) & 0xFFFFFFFF, $l3);
namespace\__storeI64($l12 + 776, (namespace\__loadI64($l12 + 720)));
namespace\__storeI64($l12 + 768, (namespace\__loadI64($l12 + 712)));
namespace\__storeI64($l12 + 760, (namespace\__loadI64($l12 + 704)));
namespace\__storeI64($l12 + 752, (namespace\__loadI64($l12 + 696)));
$l3 = 1;
continue 2;
B120:
$l24 = (namespace\__loadI64($l12 + 160));
$l25 = (\is_int($v64 = $l24 + -1) ? $v64 : namespace\__add64($l24, -1));
if ((!(($l24 ^ \PHP_INT_MIN) < ($l25 ^ \PHP_INT_MIN)))) { goto B116; }
namespace\f45(343316718, 125);
namespace\__trap();
B119:
$l24 = (namespace\__loadI64($l12 + 160));
if ((((1 ^ \PHP_INT_MIN) < ($l24 ^ \PHP_INT_MIN)))) { goto B117; }
goto B115;
B118:
$l24 = (namespace\__loadI64($l12 + 160));
$l25 = (\is_int($v64 = $l24 + -1) ? $v64 : namespace\__add64($l24, -1));
if ((!(($l24 ^ \PHP_INT_MIN) < ($l25 ^ \PHP_INT_MIN)))) { goto B226; }
namespace\f45(343316718, 142);
namespace\__trap();
B226:
$l1 = ((namespace\__loadI32($l12 + 152)) + (namespace\__mul32((($l25 & 0xFFFFFFFF)), 48))) & 0xFFFFFFFF;
F1428::run(($l12 + 48) & 0xFFFFFFFF, $l1, ($l8 + 8) & 0xFFFFFFFF);
if ((!(($l25 ^ \PHP_INT_MIN) < ($l24 ^ \PHP_INT_MIN)))) { goto B238; }
namespace\__copy($__bloodpdfEngineM, $l1, ($l12 + 48) & 0xFFFFFFFF, 48);
goto B115;
B238:
namespace\f48(343316718, 146);
namespace\__trap();
B117:
namespace\__storeI64($l12 + 160, (\is_int($v64 = $l24 + -1) ? $v64 : namespace\__add64($l24, -1)));
goto B115;
B116:
$l1 = ((namespace\__loadI32($l12 + 152)) + (namespace\__mul32((($l25 & 0xFFFFFFFF)), 48))) & 0xFFFFFFFF;
$l7 = (namespace\__loadF64($l1));
$l6 = (namespace\__loadF64($l1 + 8));
$l13 = (namespace\__loadF64($l1 + 16));
$l14 = (namespace\__loadF64($l1 + 24));
$l15 = (namespace\__loadF64($l1 + 32));
$l16 = (namespace\__loadF64($l1 + 40));
$l1 = (namespace\f74(($l12 + 152) & 0xFFFFFFFF, 48, 686633437));
namespace\__storeF64($l1 + 40, $l16);
namespace\__storeF64($l1 + 32, $l15);
namespace\__storeF64($l1 + 24, $l14);
namespace\__storeF64($l1 + 16, $l13);
namespace\__storeF64($l1 + 8, $l6);
namespace\__storeF64($l1, $l7);
B115:
$l19 = (\is_int($v64 = $l19 + 1) ? $v64 : namespace\__add64($l19, 1));
$l8 = ($l8 + 624) & 0xFFFFFFFF;
continue 1;
}
break;
}
B20:
$__bloodpdfEngineG0 = ($l12 + 784) & 0xFFFFFFFF;
}
}
