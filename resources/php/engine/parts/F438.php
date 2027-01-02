<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F438 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6) {
$l8 = 0;
$l9 = 0;
$l7 = (namespace\__loadI32($l0 + 84));
if ((!(($l7 ^ \PHP_INT_MIN) < ($l2 ^ \PHP_INT_MIN)))) { goto B5; }
$l8 = (namespace\__loadI32($l0 + 88));
if ((!(($l8 ^ \PHP_INT_MIN) < ($l4 ^ \PHP_INT_MIN)))) { goto B4; }
$l1 = ($l1 + ((($l7 * 3152) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if ((((namespace\__loadI328U($l0 + 106)) !== 6))) { goto B16; }
$l9 = 0;
if (((namespace\__loadI328U($l1 + 3103)))) { goto B15; }
B16:
$l9 = 1;
$l7 = ($l3 + ((($l8 * 96) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if ((((namespace\__loadF64($l7 + 64)) > (0.0)))) { goto B15; }
if ((((namespace\__loadF64($l7 + 72)) > (0.0)))) { goto B15; }
if ((((namespace\__loadF64($l7 + 80)) > (0.0)))) { goto B15; }
if ((((namespace\__loadF64($l7 + 88)) > (0.0)))) { goto B15; }
$l9 = 0;
B15:
$l3 = 1;
$l7 = 1;
$l0 = (namespace\__loadI32($l0 + 92));
if ((($l0 === 4294967295))) { goto B43; }
$l7 = 1;
if ((!(($l0 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN)))) { goto B43; }
$l7 = 0;
$l0 = ($l5 + ((($l0 * 696) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if ((((namespace\__loadI64((($l0 + 200) & 0xFFFFFFFF))) !== 0))) { goto B43; }
if ((((namespace\__loadI64((($l0 + 464) & 0xFFFFFFFF))) !== 0))) { goto B43; }
if ((((namespace\__loadI64((($l0 + 488) & 0xFFFFFFFF))) !== 0))) { goto B43; }
if (((namespace\__loadI328U($l0)))) { goto B43; }
$l7 = (int)(((namespace\__loadI64((($l0 + 512) & 0xFFFFFFFF))) === 0));
B43:
if (((namespace\__loadI328U((($l1 + 3051) & 0xFFFFFFFF))))) { goto B68; }
if (((namespace\__loadI328U($l1 + 600)))) { goto B68; }
if (((namespace\__loadI328U($l1 + 176)))) { goto B68; }
if (((namespace\__loadI328U($l1 + 1016)))) { goto B68; }
$l3 = 1;
$t36 = namespace\__loadI64((($l1 + 2560) & 0xFFFFFFFF));
if ((($l7 ^ 1) | ((int)(($t36 !== 0))))) { goto B68; }
if ((((namespace\__loadI64((($l1 + 1816) & 0xFFFFFFFF))) !== 0))) { goto B68; }
$t40 = F2046::run($l1);
if ((($l9 | $t40) & 1)) { goto B3; }
if (((((int)(((namespace\__loadF64($l1 + 2784)) > (0.0)))) === 0))) { goto B91; }
$l3 = 1;
if ((((namespace\__loadI328U($l1 + 2796)) > 1))) { goto B68; }
B91:
if (((namespace\__loadI328U($l1)))) { goto B3; }
if (((namespace\__loadI328U($l1 + 3062)))) { goto B3; }
if (((namespace\__loadI328U($l1 + 3063)))) { goto B3; }
if (((namespace\__loadI328U($l1 + 3064)))) { goto B3; }
$l3 = 1;
if ((((namespace\__loadF64($l1 + 2816)) < (1.0)))) { goto B68; }
$l3 = 1;
if (((F164::run($l1)) & 1)) { goto B68; }
if ((((namespace\__loadI64((($l1 + 1960) & 0xFFFFFFFF))) !== 0))) { goto B68; }
$l3 = 1;
if (((F599::run($l1)) & 1)) { goto B68; }
if (((namespace\__loadI328U($l1 + 3068)))) { goto B68; }
$l3 = (namespace\__loadI328U($l1 + 3135));
B68:
$s0 = $l3;
return $s0;
B5:
namespace\f48(1444883, 5);
namespace\__trap();
B4:
namespace\f48(1444883, 10);
namespace\__trap();
B3:
return 1;
}
}
