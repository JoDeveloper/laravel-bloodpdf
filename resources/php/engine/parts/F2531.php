<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2531 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineG0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l12 = 0;
$l13 = 0;
$l4 = ($__bloodpdfEngineG0 - 80) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l4;
F443::run($l0);
$l5 = (namespace\__loadI328U($l2 + 93));
$l6 = (($l5) ? $l5 : 8);
if (((namespace\__loadI328U($l2 + 88)))) { goto B20; }
namespace\f97(($l4 + 56) & 0xFFFFFFFF, 240);
$t3 = namespace\__loadI6432U($l2 + 76);
$t4 = namespace\__loadI6432U($l2 + 80);
F1398::run(($l4 + 56) & 0xFFFFFFFF, $t3, $t4);
namespace\f98(($l4 + 56) & 0xFFFFFFFF, 1093290, 13);
$l5 = (namespace\__loadI328U($l2 + 89));
F2532::run(($l4 + 56) & 0xFFFFFFFF, $l5, $l3);
F454::run(($l4 + 56) & 0xFFFFFFFF, 1245768, $l6);
if ((($l5 !== 2))) { goto B33; }
if (((((namespace\__loadI328U($l2 + 90)) & 1) === 0))) { goto B33; }
namespace\f98(($l4 + 56) & 0xFFFFFFFF, 1060789, 26);
B33:
namespace\f98(($l4 + 56) & 0xFFFFFFFF, 1059159, 19);
$l5 = (F2533::run($l0, $l1));
$l1 = (namespace\__loadI32($l4 + 56));
$l7 = (namespace\__loadI64($l4 + 64));
$t12 = namespace\__loadI32($l2);
$l6 = (namespace\__loadI64($l2 + 8));
F2508::run($l0, $l5, (($l7 === 0)) ? 1299072 : $l1, $l7, (($l6 === 0)) ? 1299072 : $t12, $l6, 0);
if (((((int)(((namespace\__loadI64($l4 + 72)) === 0))) === 0))) { goto B19; }
goto B18;
B20:
$l8 = 0;
$l9 = (namespace\__loadI64((($l2 + 32) & 0xFFFFFFFF)));
if ((($l9 !== 0))) { goto B59; }
$l7 = (namespace\__loadI6432U($l2 + 80));
$l10 = (namespace\__loadI6432U($l2 + 76));
goto B58;
B59:
namespace\__zero24($l4 + 32);
$l10 = (namespace\__loadI6432U($l2 + 76));
$l7 = (namespace\__loadI6432U($l2 + 80));
F1398::run(($l4 + 32) & 0xFFFFFFFF, $l10, $l7);
namespace\f98(($l4 + 32) & 0xFFFFFFFF, 1088297, 44);
$l5 = (namespace\__loadI328U($l2 + 92));
$l11 = (namespace\__loadI328U($l0 + 866));
$l12 = (F100::run(($l0 + 280) & 0xFFFFFFFF));
$l13 = (namespace\__loadI32($l4 + 32));
$l8 = (namespace\__loadI64($l4 + 40));
$t27 = namespace\__loadI32($l2 + 24);
F2534::run($l0, $l12, (($l8 === 0)) ? 1299072 : $l13, $l8, $t27, $l9, ($l5) ? 2 : $l11);
if ((((namespace\__loadI64($l4 + 48)) === 0))) { goto B91; }
namespace\f85($l13);
B91:
$l8 = ($l12 << (32 & 63)) | 1;
B58:
namespace\__zero24($l4 + 8);
F1398::run(($l4 + 8) & 0xFFFFFFFF, $l10, $l7);
namespace\f98(($l4 + 8) & 0xFFFFFFFF, 1093290, 13);
$l7 = (namespace\__loadI64((($l2 + 56) & 0xFFFFFFFF)));
if ((((2 ^ \PHP_INT_MIN) < ($l7 ^ \PHP_INT_MIN)))) { goto B105; }
$t32 = namespace\__loadI328U($l2 + 89);
F2532::run(($l4 + 8) & 0xFFFFFFFF, $t32, $l3);
goto B104;
B105:
F454::run(($l4 + 8) & 0xFFFFFFFF, 1245600, namespace\__add64((namespace\__divu64($l7, 3)), -1));
namespace\f98(($l4 + 8) & 0xFFFFFFFF, 1068860, 2);
$l5 = (namespace\__loadI32($l2 + 48));
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l7 === 0))) { goto B118; }
$t35 = namespace\__loadI328U($l5);
F1792::run(($l4 + 8) & 0xFFFFFFFF, $t35);
$l7 = (\is_int($v64 = $l7 + -1) ? $v64 : namespace\__add64($l7, -1));
$l5 = ($l5 + 1) & 0xFFFFFFFF;
continue 1;
}
B118:
namespace\f98(($l4 + 8) & 0xFFFFFFFF, 1060772, 2);
B104:
F454::run(($l4 + 8) & 0xFFFFFFFF, 1245768, $l6);
if ((((namespace\__loadI328U($l2 + 94)) !== 15))) { goto B133; }
if ((((namespace\__loadI328U($l2 + 91)) !== 1))) { goto B133; }
$l5 = (namespace\__loadI328U($l2 + 95));
F454::run(($l4 + 8) & 0xFFFFFFFF, 1246752, (($l5) ? $l5 : 3));
F454::run(($l4 + 8) & 0xFFFFFFFF, 1245768, $l6);
F454::run(($l4 + 8) & 0xFFFFFFFF, 1246584, $l10);
namespace\f98(($l4 + 8) & 0xFFFFFFFF, 1068493, 3);
B133:
if ((((namespace\__loadI328U($l2 + 90)) !== 1))) { goto B147; }
if ((((namespace\__loadI328U($l2 + 89)) !== 2))) { goto B147; }
namespace\f98(($l4 + 8) & 0xFFFFFFFF, 1060789, 26);
B147:
if (((($l8 & 255) !== 1))) { goto B156; }
F450::run(($l4 + 8) & 0xFFFFFFFF, 1247712, (((($l8 >> 32) & 4294967295)) & 0xFFFFFFFF));
B156:
$l3 = (namespace\__loadI328U($l2 + 91));
$l11 = (namespace\__loadI328U($l0 + 866));
$l5 = (F2533::run($l0, $l1));
$l1 = (namespace\__loadI32($l4 + 8));
$l7 = (namespace\__loadI64($l4 + 16));
$t51 = namespace\__loadI32($l2);
$l6 = (namespace\__loadI64($l2 + 8));
F2534::run($l0, $l5, (($l7 === 0)) ? 1299072 : $l1, $l7, (($l6 === 0)) ? 1299072 : $t51, $l6, ($l3) ? 2 : $l11);
if ((((namespace\__loadI64($l4 + 24)) === 0))) { goto B18; }
B19:
namespace\f85($l1);
B18:
$__bloodpdfEngineG0 = ($l4 + 80) & 0xFFFFFFFF;
return $l5;
}
}
