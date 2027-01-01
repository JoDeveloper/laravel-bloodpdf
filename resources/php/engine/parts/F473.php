<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F473 {
public static function run($l0, $l1, $l2, $l3, $l4) {
$l6 = 0;
$l7 = 0;
$t0 = namespace\__loadI64($l1 + 264);
$l5 = (namespace\__loadI32($l0 + 84));
if ((!(($l5 ^ \PHP_INT_MIN) < ($t0 ^ \PHP_INT_MIN)))) { goto B5; }
$t3 = namespace\__loadI64($l2 + 136);
$l6 = (namespace\__loadI32($l0 + 88));
if ((!(($l6 ^ \PHP_INT_MIN) < ($t3 ^ \PHP_INT_MIN)))) { goto B4; }
$l1 = ((namespace\__loadI32($l1 + 256)) + ((($l5 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l2 = (namespace\__loadI32($l2 + 128));
if ((((namespace\__loadI328U($l0 + 102)) !== 6))) { goto B21; }
$l7 = 0;
if (((namespace\__loadI328U($l1 + 3079)))) { goto B20; }
B21:
$l7 = 1;
$l2 = ($l2 + ((($l6 * 96) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if ((((namespace\__loadF64((($l2 + 64) & 0xFFFFFFFF))) > (0.0)))) { goto B20; }
if ((((namespace\__loadF64((($l2 + 72) & 0xFFFFFFFF))) > (0.0)))) { goto B20; }
if ((((namespace\__loadF64((($l2 + 80) & 0xFFFFFFFF))) > (0.0)))) { goto B20; }
if ((((namespace\__loadF64((($l2 + 88) & 0xFFFFFFFF))) > (0.0)))) { goto B20; }
$l7 = 0;
B20:
$l5 = 1;
$l2 = 1;
$l0 = (namespace\__loadI32($l0 + 92));
if ((($l0 === 4294967295))) { goto B48; }
$l2 = 1;
if ((!(($l0 ^ \PHP_INT_MIN) < ($l4 ^ \PHP_INT_MIN)))) { goto B48; }
$l2 = 0;
$l0 = ($l3 + ((($l0 * 696) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if ((((namespace\__loadI64((($l0 + 200) & 0xFFFFFFFF))) !== 0))) { goto B48; }
if ((((namespace\__loadI64((($l0 + 464) & 0xFFFFFFFF))) !== 0))) { goto B48; }
if ((((namespace\__loadI64((($l0 + 488) & 0xFFFFFFFF))) !== 0))) { goto B48; }
if (((namespace\__loadI328U($l0)))) { goto B48; }
$l2 = (int)(((namespace\__loadI64((($l0 + 512) & 0xFFFFFFFF))) === 0));
B48:
if (((namespace\__loadI328U((($l1 + 3027) & 0xFFFFFFFF))))) { goto B73; }
if (((namespace\__loadI328U($l1 + 600)))) { goto B73; }
if (((namespace\__loadI328U($l1 + 176)))) { goto B73; }
if (((namespace\__loadI328U($l1 + 1016)))) { goto B73; }
$l5 = 1;
$t40 = namespace\__loadI64((($l1 + 2536) & 0xFFFFFFFF));
if ((($l2 ^ 1) | ((int)(($t40 !== 0))))) { goto B73; }
if ((((namespace\__loadI64((($l1 + 1792) & 0xFFFFFFFF))) !== 0))) { goto B73; }
$t44 = F2017::run($l1);
if ((($l7 | $t44) & 1)) { goto B3; }
if (((((int)(((namespace\__loadF64($l1 + 2760)) > (0.0)))) === 0))) { goto B96; }
$l5 = 1;
if ((((namespace\__loadI328U($l1 + 2772)) > 1))) { goto B73; }
B96:
if (((namespace\__loadI328U($l1)))) { goto B3; }
if (((namespace\__loadI328U($l1 + 3038)))) { goto B3; }
if (((namespace\__loadI328U($l1 + 3039)))) { goto B3; }
if (((namespace\__loadI328U($l1 + 3040)))) { goto B3; }
$l5 = 1;
if ((((namespace\__loadF64($l1 + 2792)) < (1.0)))) { goto B73; }
$l5 = 1;
if (((F169::run($l1)) & 1)) { goto B73; }
if ((((namespace\__loadI64((($l1 + 1936) & 0xFFFFFFFF))) !== 0))) { goto B73; }
$l5 = 1;
if (((F605::run($l1)) & 1)) { goto B73; }
if (((namespace\__loadI328U($l1 + 3044)))) { goto B73; }
$l5 = (namespace\__loadI328U($l1 + 3111));
B73:
$s0 = $l5;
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
