<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1439 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l7 = 0.0;
$l8 = 0.0;
$l9 = 0.0;
$l10 = 0.0;
$l11 = 0;
$l12 = 0.0;
$l13 = 0.0;
$l14 = 0.0;
$l15 = 0.0;
$l16 = 0.0;
$l17 = 0.0;
$l18 = 0.0;
$l19 = 0;
$l4 = (namespace\__loadI3216S($l1 + 52));
$t1 = namespace\__loadI3216S($l1 + 50);
$l5 = (float)($t1 >= 0x80000000 ? $t1 - 0x100000000 : $t1);
$t2 = namespace\__loadI3216S($l1 + 48);
$l6 = namespace\__fdiv(((float)($t2 >= 0x80000000 ? $t2 - 0x100000000 : $t2)), (10000.0));
if (($addr = $l1) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$l7 = (\unpack('e', $__bloodpdfEngineM, $addr)[1]);
$l8 = (namespace\__loadF32($l1 + 36));
$l9 = (namespace\__loadF32($l1 + 32));
if (((((int)(($l9 < (0.0)))) === 0))) { goto B26; }
$l10 = $l7 + ($l3 * $l6);
goto B25;
B26:
$t7 = namespace\__loadI3216S($l1 + 56);
$l10 = ($l3 * (namespace\__fdiv(((float)($t7 >= 0x80000000 ? $t7 - 0x100000000 : $t7)), (10000.0)))) + $l9;
B25:
$l11 = (namespace\__loadI3216S($l1 + 54));
$l12 = (float)($l4 >= 0x80000000 ? $l4 - 0x100000000 : $l4);
$l9 = (namespace\__loadF32($l1 + 40));
$l13 = namespace\__fdiv($l5, (10000.0));
if (($addr = $l1 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$l14 = (\unpack('e', $__bloodpdfEngineM, $addr)[1]);
if (((((int)(($l8 < (0.0)))) === 0))) { goto B47; }
$l5 = $l14 + ($l3 * $l13);
goto B46;
B47:
$t12 = namespace\__loadI3216S($l1 + 58);
$l5 = ($l3 * (namespace\__fdiv(((float)($t12 >= 0x80000000 ? $t12 - 0x100000000 : $t12)), (10000.0)))) + $l8;
B46:
$l15 = (float)($l11 >= 0x80000000 ? $l11 - 0x100000000 : $l11);
$l8 = (namespace\__loadF32($l1 + 44));
$l16 = namespace\__fdiv($l12, (10000.0));
if (($addr = $l1 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$l17 = (\unpack('e', $__bloodpdfEngineM, $addr)[1]);
if (((((int)(($l9 < (0.0)))) === 0))) { goto B64; }
$l12 = $l17 + ($l3 * $l16);
goto B63;
B64:
$t16 = namespace\__loadI3216S($l1 + 60);
$l12 = ($l3 * (namespace\__fdiv(((float)($t16 >= 0x80000000 ? $t16 - 0x100000000 : $t16)), (10000.0)))) + $l9;
B63:
$l15 = namespace\__fdiv($l15, (10000.0));
if (($addr = $l1 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$l18 = (\unpack('e', $__bloodpdfEngineM, $addr)[1]);
if (((((int)(($l8 < (0.0)))) === 0))) { goto B78; }
$l3 = $l18 + ($l3 * $l15);
goto B77;
B78:
$t19 = namespace\__loadI3216S($l1 + 62);
$l3 = ($l3 * (namespace\__fdiv(((float)($t19 >= 0x80000000 ? $t19 - 0x100000000 : $t19)), (10000.0)))) + $l8;
B77:
namespace\__storeI64($l0 + 48, 0);
namespace\__storeI64($l0 + 56, 0);
$l15 = $l18 + ($l2 * $l15);
$l1 = ((int)(($l15 > (0.0)))) & ((int)(($l3 > (0.0))));
namespace\__storeF32($l0 + 44, ($l1) ? (namespace\__f32($l3)) : (0.0));
$l3 = $l17 + ($l2 * $l16);
$l4 = ((int)(($l3 > (0.0)))) & ((int)(($l12 > (0.0))));
namespace\__storeF32($l0 + 40, ($l4) ? (namespace\__f32($l12)) : (0.0));
$l12 = $l14 + ($l2 * $l13);
$l11 = ((int)(($l12 > (0.0)))) & ((int)(($l5 > (0.0))));
namespace\__storeF32($l0 + 36, ($l11) ? (namespace\__f32($l5)) : (0.0));
$l2 = $l7 + ($l2 * $l6);
$l19 = ((int)(($l2 > (0.0)))) & ((int)(($l10 > (0.0))));
namespace\__storeF32($l0 + 32, ($l19) ? (namespace\__f32($l10)) : (0.0));
namespace\__storeF64($l0 + 24, ($l1) ? $l15 : (0.0));
namespace\__storeF64($l0 + 16, ($l4) ? $l3 : (0.0));
namespace\__storeF64($l0 + 8, ($l11) ? $l12 : (0.0));
namespace\__storeF64($l0, ($l19) ? $l2 : (0.0));
}
}
