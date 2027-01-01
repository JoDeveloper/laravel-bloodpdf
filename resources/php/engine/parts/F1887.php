<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1887 {
public static function run($l0, $l1) {
global $__bloodpdfEngineG0;
$l2 = ($__bloodpdfEngineG0 - 112) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l2;
$l3 = \abs($l1);
if (((((int)(($l3 < (0.7853981633974482)))) === 0))) { goto B5; }
if ((($l1 != (0.0)))) { goto B9; }
$l3 = 1.0;
goto B4;
B9:
$l1 = (F2761::run($l1, 0.0));
$l3 = (F2760::run($l3, 0.0));
goto B4;
B5:
if (((((int)(($l3 < (67108864.0)))) === 0))) { goto B23; }
F2768::run(($l2 + 72) & 0xFFFFFFFF, $l1);
if ((((namespace\__loadI328U($l2 + 88)) !== 1))) { goto B22; }
$t7 = namespace\__loadI64($l2 + 80);
$t8 = namespace\__loadF64($l2 + 96);
$t9 = namespace\__loadF64($l2 + 104);
F2783::run($l2, $t7, $t8, $t9);
$l3 = (namespace\__loadF64($l2 + 8));
$l1 = (namespace\__loadF64($l2));
goto B4;
B23:
if ((!namespace\__ltu64(-9007199254740993, ((\unpack('q', \pack('e', $l1))[1]) << (1 & 63))))) { goto B21; }
$l1 = NAN;
$l3 = NAN;
goto B4;
B22:
$t13 = namespace\__loadF64($l2 + 72);
F2784::run(($l2 + 16) & 0xFFFFFFFF, $l1, $t13);
$l3 = (namespace\__loadF64($l2 + 24));
$l1 = (namespace\__loadF64($l2 + 16));
goto B4;
B21:
F2769::run(($l2 + 48) & 0xFFFFFFFF, $l3);
$t16 = namespace\__loadI64($l2 + 48);
$t17 = namespace\__loadF64($l2 + 56);
$t18 = namespace\__loadF64($l2 + 64);
F2783::run(($l2 + 32) & 0xFFFFFFFF, $t16, $t17, $t18);
$l3 = (namespace\__loadF64($l2 + 32));
$l1 = (($l1 < (0.0))) ? (-$l3) : $l3;
$l3 = (namespace\__loadF64($l2 + 40));
B4:
namespace\__storeF64($l0 + 8, $l3);
namespace\__storeF64($l0, $l1);
$__bloodpdfEngineG0 = ($l2 + 112) & 0xFFFFFFFF;
}
}
