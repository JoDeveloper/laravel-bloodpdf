<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1424 {
public static function run($l0) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l1 = 0;
if (($addr = $l0) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
if (((((int)(((\unpack('e', $__bloodpdfEngineM, $addr)[1]) <= (0.0)))) === 0))) { goto B3; }
$l1 = 1;
$t2 = namespace\__loadI3216S($l0 + 48);
if (((($t2 >= 0x80000000 ? $t2 - 0x100000000 : $t2) < namespace\__s32(1)))) { goto B2; }
B3:
if ((((namespace\__loadF32($l0 + 32)) == (0.0)))) { goto B13; }
$l1 = 0;
goto B2;
B13:
$t6 = namespace\__loadI3216S($l0 + 56);
$l1 = (int)((($t6 >= 0x80000000 ? $t6 - 0x100000000 : $t6) < namespace\__s32(1)));
B2:
if (($addr = $l0 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
if (((((int)(((\unpack('e', $__bloodpdfEngineM, $addr)[1]) <= (0.0)))) === 0))) { goto B24; }
$t9 = namespace\__loadI3216S($l0 + 50);
if (((($t9 >= 0x80000000 ? $t9 - 0x100000000 : $t9) < namespace\__s32(1)))) { goto B23; }
B24:
if ((((namespace\__loadF32($l0 + 36)) == (0.0)))) { goto B33; }
$l1 = 0;
goto B23;
B33:
$t13 = namespace\__loadI3216S($l0 + 58);
$l1 = $l1 & ((int)((($t13 >= 0x80000000 ? $t13 - 0x100000000 : $t13) < namespace\__s32(1))));
B23:
if (($addr = $l0 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
if (((((int)(((\unpack('e', $__bloodpdfEngineM, $addr)[1]) <= (0.0)))) === 0))) { goto B44; }
$t16 = namespace\__loadI3216S($l0 + 52);
if (((($t16 >= 0x80000000 ? $t16 - 0x100000000 : $t16) < namespace\__s32(1)))) { goto B43; }
B44:
if ((((namespace\__loadF32($l0 + 40)) == (0.0)))) { goto B53; }
$l1 = 0;
goto B43;
B53:
$t20 = namespace\__loadI3216S($l0 + 60);
$l1 = $l1 & ((int)((($t20 >= 0x80000000 ? $t20 - 0x100000000 : $t20) < namespace\__s32(1))));
B43:
if (($addr = $l0 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
if (((((int)(((\unpack('e', $__bloodpdfEngineM, $addr)[1]) <= (0.0)))) === 0))) { goto B64; }
$t23 = namespace\__loadI3216S($l0 + 54);
if (((($t23 >= 0x80000000 ? $t23 - 0x100000000 : $t23) < namespace\__s32(1)))) { goto B63; }
B64:
if ((((namespace\__loadF32($l0 + 44)) == (0.0)))) { goto B73; }
$s0 = 0;
return $s0;
B73:
$t27 = namespace\__loadI3216S($l0 + 62);
$l1 = $l1 & ((int)((($t27 >= 0x80000000 ? $t27 - 0x100000000 : $t27) < namespace\__s32(1))));
B63:
return $l1;
}
}
