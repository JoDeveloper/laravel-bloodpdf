<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1900 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineG0;
$l8 = 0.0;
$l9 = 0.0;
$l10 = 0.0;
$l11 = 0.0;
$l12 = 0;
$l13 = 0;
$l7 = ($__bloodpdfEngineG0 - 224) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l7;
$t1 = (namespace\f63(1231968, $l3));
if ($t1 === 0) { goto B19; } elseif ($t1 === 1) { goto B18; } elseif ($t1 === 2) { goto B17; } elseif ($t1 === 3) { goto B16; } elseif ($t1 === 4) { goto B15; } elseif ($t1 === 5) { goto B14; } elseif ($t1 === 6) { goto B14; } else { goto B13; }
B19:
F1897::run(($l7 + 168) & 0xFFFFFFFF, $l1, $l2, 1225472);
if ((((namespace\__loadI328U($l7 + 168)) === 0))) { goto B13; }
namespace\__storeI64($l7 + 216, (namespace\__loadI64($l7 + 192)));
namespace\__storeI64($l7 + 208, (namespace\__loadI64($l7 + 184)));
namespace\__storeI64($l7 + 200, (namespace\__loadI64($l7 + 176)));
F1841::run($l0, ($l7 + 200) & 0xFFFFFFFF);
if ((((namespace\__loadI64($l7 + 216)) >= 1))) { goto B12; }
goto B11;
B18:
$l8 = (F1894::run($l1, $l2, 1244624, $l4, $l6));
$l9 = (F1894::run($l1, $l2, 1244696, $l5, $l6));
$l10 = (F1894::run($l1, $l2, 1247696, $l4, $l6));
$l11 = (F1894::run($l1, $l2, 1241016, $l5, $l6));
F1895::run(($l7 + 24) & 0xFFFFFFFF, $l1, $l2, 1232280, $l4, $l6);
$l4 = (namespace\__loadF64($l7 + 32));
$l12 = (namespace\__loadI64($l7 + 24));
F1895::run(($l7 + 8) & 0xFFFFFFFF, $l1, $l2, 1225664, $l5, $l6);
$l6 = (namespace\__loadF64($l7 + 16));
$l2 = (int)(((namespace\__loadI64($l7 + 8)) === 0));
$l1 = (int)(($l12 === 0));
F1567::run($l0, $l8, $l9, $l10, $l11, ($l1) ? (($l2) ? (0.0) : $l6) : $l4, ($l2) ? (($l1) ? (0.0) : $l4) : $l6);
goto B11;
B17:
$t17 = F1894::run($l1, $l2, 1228832, $l4, $l6);
$t18 = F1894::run($l1, $l2, 1228976, $l5, $l6);
$l6 = (F1894::run($l1, $l2, 1234472, $l4, $l6));
F1901::run($l0, $t17, $t18, $l6, $l6);
goto B11;
B16:
$t20 = F1894::run($l1, $l2, 1228832, $l4, $l6);
$t21 = F1894::run($l1, $l2, 1228976, $l5, $l6);
$t22 = F1894::run($l1, $l2, 1232280, $l4, $l6);
$t23 = F1894::run($l1, $l2, 1225664, $l5, $l6);
F1901::run($l0, $t20, $t21, $t22, $t23);
goto B11;
B15:
$l8 = (F1894::run($l1, $l2, 1234688, $l4, $l6));
$l9 = (F1894::run($l1, $l2, 1234208, $l5, $l6));
$l4 = (F1894::run($l1, $l2, 1235168, $l4, $l6));
$l6 = (F1894::run($l1, $l2, 1234448, $l5, $l6));
namespace\__zero24($l7 + 144);
F1305::run(($l7 + 144) & 0xFFFFFFFF, $l8, $l9);
F1306::run(($l7 + 144) & 0xFFFFFFFF, $l4, $l6);
namespace\__storeI64($l0 + 16, (namespace\__loadI64($l7 + 160)));
namespace\__storeI64($l0 + 8, (namespace\__loadI64($l7 + 152)));
namespace\__storeI64($l0, (namespace\__loadI64($l7 + 144)));
goto B11;
B14:
F1897::run(($l7 + 88) & 0xFFFFFFFF, $l1, $l2, 1225736);
if ((((namespace\__loadI328U($l7 + 88)) === 0))) { goto B13; }
namespace\__storeI64($l7 + 136, (namespace\__loadI64($l7 + 112)));
namespace\__storeI64($l7 + 128, (namespace\__loadI64($l7 + 104)));
namespace\__storeI64($l7 + 120, (namespace\__loadI64($l7 + 96)));
F1902::run(($l7 + 64) & 0xFFFFFFFF, ($l7 + 120) & 0xFFFFFFFF);
if ((((namespace\__loadI64($l7 + 136)) < 1))) { goto B108; }
namespace\f64(($l7 + 120) & 0xFFFFFFFF);
B108:
$l12 = 3;
$l13 = (namespace\__loadI64($l7 + 72));
if ((!((3 ^ \PHP_INT_MIN) < ($l13 ^ \PHP_INT_MIN)))) { goto B116; }
namespace\__zero24($l7 + 40);
$l1 = (namespace\__loadI32($l7 + 64));
$t41 = namespace\__loadF64($l1);
$t42 = namespace\__loadF64((($l1 + 8) & 0xFFFFFFFF));
F1305::run(($l7 + 40) & 0xFFFFFFFF, $t41, $t42);
$l2 = ($l1 + 16) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((!(($l12 ^ \PHP_INT_MIN) < ($l13 ^ \PHP_INT_MIN)))) { goto B115; }
$t44 = namespace\__loadF64($l2);
$t45 = namespace\__loadF64((($l2 + 8) & 0xFFFFFFFF));
F1306::run(($l7 + 40) & 0xFFFFFFFF, $t44, $t45);
$l12 = (\is_int($v64 = $l12 + 2) ? $v64 : namespace\__add64($l12, 2));
$l2 = ($l2 + 16) & 0xFFFFFFFF;
continue 1;
}
B116:
if ((((namespace\__loadI64($l7 + 80)) === 0))) { goto B13; }
namespace\f85((namespace\__loadI6432U($l7 + 64)));
goto B13;
B115:
if ((((namespace\__loadI64($l7 + 80)) === 0))) { goto B149; }
namespace\f85($l1);
B149:
$l12 = (namespace\__loadI64($l3 + 16));
$t52 = namespace\__loadI64($l3 + 8);
$l2 = (int)(($l12 < -6917529027641081856));
if ((((($l2) ? (((($l12 >> 56) & 255)) & 31) : $t52) !== 7))) { goto B155; }
$t54 = namespace\__loadI32($l3);
if (((namespace\f21(($l2) ? $l3 : $t54, 1054889, 7)))) { goto B155; }
F1307::run(($l7 + 40) & 0xFFFFFFFF);
B155:
namespace\__storeI64($l0 + 16, (namespace\__loadI64($l7 + 56)));
namespace\__storeI64($l0 + 8, (namespace\__loadI64($l7 + 48)));
namespace\__storeI64($l0, (namespace\__loadI64($l7 + 40)));
goto B11;
B13:
namespace\__zero24($l0);
goto B11;
B12:
namespace\f64(($l7 + 200) & 0xFFFFFFFF);
B11:
$__bloodpdfEngineG0 = ($l7 + 224) & 0xFFFFFFFF;
}
}
