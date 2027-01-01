<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1567 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineG0;
$l4 = ($__bloodpdfEngineG0 - 128) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l4;
$l5 = 0;
$l6 = 0;
if ((($l2 === 0))) { goto B7; }
namespace\f78(($l4 + 80) & 0xFFFFFFFF, 0, 0, 0, 56, $l2, 0, 2290726263);
$l5 = (namespace\__loadI32($l4 + 80));
$l6 = (namespace\__loadI64($l4 + 96));
B7:
namespace\__store24($l4 + 104, $l6, 0, $l5);
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l2 === 0))) { goto B20; }
$t5 = (namespace\__loadI328U($l1));
if ($t5 === 0) { goto B29; } elseif ($t5 === 1) { goto B28; } elseif ($t5 === 2) { goto B27; } elseif ($t5 === 3) { goto B26; } else { goto B29; }
B29:
$t6 = namespace\__loadF64((($l1 + 8) & 0xFFFFFFFF));
$t7 = namespace\__loadF64((($l1 + 16) & 0xFFFFFFFF));
F912::run($l4, $l3, $t6, $t7);
$t8 = namespace\__loadF64($l4);
$t9 = namespace\__loadF64($l4 + 8);
F1300::run(($l4 + 104) & 0xFFFFFFFF, $t8, $t9);
goto B25;
B28:
$t10 = namespace\__loadF64((($l1 + 8) & 0xFFFFFFFF));
$t11 = namespace\__loadF64((($l1 + 16) & 0xFFFFFFFF));
F912::run(($l4 + 16) & 0xFFFFFFFF, $l3, $t10, $t11);
$t12 = namespace\__loadF64($l4 + 16);
$t13 = namespace\__loadF64($l4 + 24);
F1301::run(($l4 + 104) & 0xFFFFFFFF, $t12, $t13);
goto B25;
B27:
$t14 = namespace\__loadF64((($l1 + 8) & 0xFFFFFFFF));
$t15 = namespace\__loadF64((($l1 + 16) & 0xFFFFFFFF));
F912::run(($l4 + 64) & 0xFFFFFFFF, $l3, $t14, $t15);
$t16 = namespace\__loadF64((($l1 + 24) & 0xFFFFFFFF));
$t17 = namespace\__loadF64((($l1 + 32) & 0xFFFFFFFF));
F912::run(($l4 + 48) & 0xFFFFFFFF, $l3, $t16, $t17);
$t18 = namespace\__loadF64((($l1 + 40) & 0xFFFFFFFF));
$t19 = namespace\__loadF64((($l1 + 48) & 0xFFFFFFFF));
F912::run(($l4 + 32) & 0xFFFFFFFF, $l3, $t18, $t19);
$t20 = namespace\__loadF64($l4 + 64);
$t21 = namespace\__loadF64($l4 + 72);
$t22 = namespace\__loadF64($l4 + 48);
$t23 = namespace\__loadF64($l4 + 56);
$t24 = namespace\__loadF64($l4 + 32);
$t25 = namespace\__loadF64($l4 + 40);
F1843::run(($l4 + 104) & 0xFFFFFFFF, $t20, $t21, $t22, $t23, $t24, $t25);
goto B25;
B26:
F1302::run(($l4 + 104) & 0xFFFFFFFF);
B25:
$l2 = (\is_int($v64 = $l2 + -1) ? $v64 : namespace\__add64($l2, -1));
$l1 = ($l1 + 56) & 0xFFFFFFFF;
continue 1;
}
B20:
namespace\__storeI64($l0 + 16, (namespace\__loadI64($l4 + 120)));
namespace\__storeI64($l0 + 8, (namespace\__loadI64($l4 + 112)));
namespace\__storeI64($l0, (namespace\__loadI64($l4 + 104)));
$__bloodpdfEngineG0 = ($l4 + 128) & 0xFFFFFFFF;
}
}
