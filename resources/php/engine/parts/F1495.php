<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1495 {
public static function run($l0) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l1 = 0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
if (($addr = $l0) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
if (((((int)(((\unpack('e', $__bloodpdfEngineM, $addr)[1]) <= (0.0)))) === 0))) { goto B6; }
$l1 = 1;
$t2 = namespace\__loadI3216S($l0 + 48);
if (((($t2 >= 0x80000000 ? $t2 - 0x100000000 : $t2) < namespace\__s32(1)))) { goto B5; }
B6:
if ((((namespace\__loadF32($l0 + 32)) == (0.0)))) { goto B16; }
$l1 = 0;
goto B5;
B16:
$t6 = namespace\__loadI3216S($l0 + 56);
$l1 = (int)((($t6 >= 0x80000000 ? $t6 - 0x100000000 : $t6) < namespace\__s32(1)));
B5:
if (($addr = $l0 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
if (((((int)(((\unpack('e', $__bloodpdfEngineM, $addr)[1]) <= (0.0)))) === 0))) { goto B27; }
$l2 = 1;
$t9 = namespace\__loadI3216S($l0 + 50);
if (((($t9 >= 0x80000000 ? $t9 - 0x100000000 : $t9) < namespace\__s32(1)))) { goto B26; }
B27:
if ((((namespace\__loadF32($l0 + 36)) == (0.0)))) { goto B37; }
$l2 = 0;
goto B26;
B37:
$t13 = namespace\__loadI3216S($l0 + 58);
$l2 = (int)((($t13 >= 0x80000000 ? $t13 - 0x100000000 : $t13) < namespace\__s32(1)));
B26:
if (($addr = $l0 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
if (((((int)(((\unpack('e', $__bloodpdfEngineM, $addr)[1]) <= (0.0)))) === 0))) { goto B48; }
$l3 = 1;
$t16 = namespace\__loadI3216S($l0 + 52);
if (((($t16 >= 0x80000000 ? $t16 - 0x100000000 : $t16) < namespace\__s32(1)))) { goto B47; }
B48:
if ((((namespace\__loadF32($l0 + 40)) == (0.0)))) { goto B58; }
$l3 = 0;
goto B47;
B58:
$t20 = namespace\__loadI3216S($l0 + 60);
$l3 = (int)((($t20 >= 0x80000000 ? $t20 - 0x100000000 : $t20) < namespace\__s32(1)));
B47:
if (($addr = $l0 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
if (((((int)(((\unpack('e', $__bloodpdfEngineM, $addr)[1]) <= (0.0)))) === 0))) { goto B69; }
$l4 = 1;
$t23 = namespace\__loadI3216S($l0 + 54);
if (((($t23 >= 0x80000000 ? $t23 - 0x100000000 : $t23) < namespace\__s32(1)))) { goto B68; }
B69:
if ((((namespace\__loadF32($l0 + 44)) == (0.0)))) { goto B79; }
$l4 = 0;
goto B68;
B79:
$t27 = namespace\__loadI3216S($l0 + 62);
$l4 = (int)((($t27 >= 0x80000000 ? $t27 - 0x100000000 : $t27) < namespace\__s32(1)));
B68:
return (($l1 & $l2) & $l3) & $l4;
}
}
