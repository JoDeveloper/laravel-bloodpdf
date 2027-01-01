<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2100 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineG0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l3 = ($__bloodpdfEngineG0 - 16) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l3;
$l4 = 0;
if ((($l2 >= (0.0)))) { goto B12; }
if (((namespace\__loadI328U($l0 + 3662)) & 1)) { goto B12; }
if (((namespace\__loadI328U($l1 + 148)))) { goto B12; }
if (((namespace\__loadI328U($l1 + 149)))) { goto B12; }
$t7 = namespace\__loadF64($l1 + 72);
$t8 = namespace\__loadF64($l1 + 56);
if ((($t7 >= ($t8 + (-0.01))))) { goto B12; }
$l5 = (namespace\__loadI64($l0 + 264));
$l6 = (namespace\__loadI32($l1 + 140));
if ((!(($l6 ^ \PHP_INT_MIN) < ($l5 ^ \PHP_INT_MIN)))) { goto B31; }
$l7 = (namespace\__loadI32($l0 + 256));
$l6 = ($l7 + ((($l6 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if (((namespace\__loadI328U((($l6 + 1488) & 0xFFFFFFFF))))) { goto B12; }
if (((namespace\__loadI328U($l6 + 336)))) { goto B12; }
namespace\f508($l3, ($l6 + 2024) & 0xFFFFFFFF, $l2);
if ((((namespace\__loadI64($l3)) !== 0))) { goto B12; }
if (((((namespace\__loadI328U((($l6 + 3035) & 0xFFFFFFFF))) & 30) === 6))) { goto B28; }
$l6 = 4294967295;
$l8 = (namespace\__loadI64($l0 + 1624));
$l1 = (namespace\__loadI32($l1 + 136));
if ((!(($l1 ^ \PHP_INT_MIN) < ($l8 ^ \PHP_INT_MIN)))) { goto B55; }
$l6 = (namespace\__loadI32((((((namespace\__loadI32($l0 + 1616)) + ((($l1 * 28) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 4) & 0xFFFFFFFF)));
B55:
$l9 = ($l5 & 0xFFFFFFFF);
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l6 === 4294967295))) { goto B12; }
$l5 = $l6;
if ((!(($l5 ^ \PHP_INT_MIN) < ($l8 ^ \PHP_INT_MIN)))) { goto B30; }
$l1 = ((namespace\__loadI32($l0 + 1616)) + ((($l6 * 28) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if ((((namespace\__loadI328U((($l1 + 26) & 0xFFFFFFFF))) !== 1))) { goto B74; }
$l10 = 0;
$t32 = namespace\__loadI64($l0 + 1424);
if ((!(($l5 ^ \PHP_INT_MIN) < ($t32 ^ \PHP_INT_MIN)))) { goto B81; }
$l10 = (namespace\__loadI32((((namespace\__loadI32($l0 + 1416)) + (($l6 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF)));
B81:
if ((($l10 >= $l9))) { goto B29; }
if (((((namespace\__loadI328U((((($l7 + ((($l10 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 3035) & 0xFFFFFFFF))) & 30) === 6))) { goto B28; }
B74:
$l6 = (namespace\__loadI32((($l1 + 8) & 0xFFFFFFFF)));
continue 1;
}
B31:
namespace\f48(417701530, 26);
namespace\__trap();
B30:
namespace\f48(417701530, 75);
namespace\__trap();
B29:
namespace\f48(417701530, 83);
namespace\__trap();
B28:
$l4 = 1;
B12:
$__bloodpdfEngineG0 = ($l3 + 16) & 0xFFFFFFFF;
return $l4;
}
}
