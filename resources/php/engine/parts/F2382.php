<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2382 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l7 = 0;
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
$l19 = 0.0;
$l6 = ($__bloodpdfEngineG0 - 240) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l6;
namespace\__zero24($l6 + 216);
$l7 = ($l0 + 3048) & 0xFFFFFFFF;
$l8 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l9 = $l8 & 255;
if ((($l9 > 1))) { goto B26; }
$l10 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l11 = $l10 & 255;
if ((($l11 > 1))) { goto B25; }
$l12 = $l3;
$l13 = $l2;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l12 === 0))) { goto B38; }
$t3 = namespace\__loadI328U((($l13 + 48) & 0xFFFFFFFF));
if (((((int)(($l11 === 1))) ^ $t3) & 1)) { goto B43; }
$l14 = (namespace\f341(1231272, $l13));
$l15 = (namespace\__loadI64((($l13 + 16) & 0xFFFFFFFF)));
$t7 = namespace\__loadI64((($l13 + 8) & 0xFFFFFFFF));
$l16 = (int)(($l15 < -6917529027641081856));
$l15 = ($l16) ? (((($l15 >> 56) & 255)) & 31) : $t7;
$l17 = (int)(($l15 !== 4));
if (($l17)) { goto B50; }
$t9 = namespace\__loadI32($l13);
$l18 = (namespace\f21(($l16) ? $l13 : $t9, 1051054, 4));
if (((((int)(($l9 === 0))) === ($l14 & 1)))) { goto B49; }
if ((($l18 === 0))) { goto B49; }
goto B43;
B50:
if (((((int)(($l9 === 0))) ^ $l14) & 1)) { goto B43; }
B49:
namespace\__copy($__bloodpdfEngineM, ($l6 + 112) & 0xFFFFFFFF, $l4, 104);
if ((($l9 === 0))) { goto B72; }
$l19 = (namespace\__loadF64($l0 + 2832));
namespace\__storeF64($l6 + 112, $l19);
namespace\__storeF64($l6 + 152, $l19 * (0.5));
B72:
$l14 = ($l13 + 24) & 0xFFFFFFFF;
if (((F2383::run(($l6 + 216) & 0xFFFFFFFF, $l13, $l14)) & 1)) { goto B43; }
if ((($l15 === 16))) { goto B86; }
if ((($l15 !== 10))) { goto B85; }
$t20 = namespace\__loadI32($l13);
if (((namespace\f21(($l16) ? $l13 : $t20, 1059842, 10)))) { goto B85; }
goto B84;
B86:
$t23 = namespace\__loadI32($l13);
if ((((namespace\f21(($l16) ? $l13 : $t23, 1059394, 16)) === 0))) { goto B84; }
B85:
$t26 = F2006::run($l0, $l1, $l13, $l14, ($l6 + 112) & 0xFFFFFFFF);
if ((($l9 === 0))) { goto B43; }
if (($l17)) { goto B43; }
$t29 = namespace\__loadI32($l13);
if (((namespace\f21(($l16) ? $l13 : $t29, 1051054, 4)))) { goto B43; }
namespace\__storeF64($l0 + 2832, (namespace\__loadF64($l6 + 112)));
goto B43;
B84:
$t33 = namespace\__loadI32($l0 + 3052);
F2384::run($l5, $l7, $l13, $l14, ($l6 + 112) & 0xFFFFFFFF, $t33);
B43:
$l12 = (\is_int($v64 = $l12 + -1) ? $v64 : namespace\__add64($l12, -1));
$l13 = ($l13 + 56) & 0xFFFFFFFF;
continue 1;
}
B38:
$l10 = ($l10 + 1) & 0xFFFFFFFF;
continue 1;
}
B26:
namespace\__copy($__bloodpdfEngineM, ($l6 + 8) & 0xFFFFFFFF, $l4, 104);
$l19 = (namespace\__loadF64($l0 + 2832));
namespace\__storeF64($l6 + 8, $l19);
namespace\__storeF64($l6 + 48, $l19 * (0.5));
$l12 = 1;
$l15 = (namespace\__loadI64($l6 + 224));
$l11 = (namespace\__loadI32($l6 + 216));
$l13 = $l11;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((!(($l12 ^ \PHP_INT_MIN) < ($l15 ^ \PHP_INT_MIN)))) { goto B138; }
$t38 = namespace\__loadI32($l0 + 3052);
F2384::run($l5, $l7, $l13, ($l13 + 24) & 0xFFFFFFFF, ($l6 + 8) & 0xFFFFFFFF, $t38);
$l12 = (\is_int($v64 = $l12 + 2) ? $v64 : namespace\__add64($l12, 2));
$l13 = ($l13 + 48) & 0xFFFFFFFF;
continue 1;
}
B138:
$t39 = namespace\__loadI64($l6 + 232);
namespace\f315($l11, $l15, $t39);
F1992::run($l0);
$__bloodpdfEngineG0 = ($l6 + 240) & 0xFFFFFFFF;
return;
B25:
$l8 = ($l8 + 1) & 0xFFFFFFFF;
continue 1;
}
}
}
