<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2070 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineG0;
$l9 = 0;
$l10 = 0;
$l11 = 0.0;
$l12 = 0.0;
$l13 = 0.0;
$l14 = 0.0;
$l15 = 0.0;
$l16 = 0.0;
$l4 = ($__bloodpdfEngineG0 - 32) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l4;
$l5 = (namespace\__loadI32($l1));
$l6 = (namespace\__loadI64($l1 + 8));
$l7 = $l6;
$l8 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l9 = ($l8 & 0xFFFFFFFF);
$l10 = ($l9 + 4294967295) & 0xFFFFFFFF;
$l9 = ((($l5 + ((($l9 * 56) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 4294967240) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l6 === $l8))) { goto B24; }
$l10 = ($l10 + 1) & 0xFFFFFFFF;
$l8 = (\is_int($v64 = $l8 + 1) ? $v64 : namespace\__add64($l8, 1));
$l9 = ($l9 + 56) & 0xFFFFFFFF;
$t4 = (namespace\__loadI328U($l9));
if ($t4 === 0) { goto B33; } elseif ($t4 === 1) { goto B26; } elseif ($t4 === 2) { goto B25; } elseif ($t4 === 3) { continue 1; } else { goto B33; }
B33:
break;
}
$t5 = namespace\__loadF64($l9 + 16);
$l11 = $l3 + $t5;
$t6 = namespace\__loadF64($l9 + 8);
$l12 = $l2 + $t6;
if (((((int)(((namespace\__loadI64($l1 + 16)) === 0))) === 0))) { goto B45; }
namespace\__store24($l4 + 8, 0, $l7, $l5);
F2074::run(($l4 + 8) & 0xFFFFFFFF, $l7, $l7);
$l5 = (namespace\__loadI32($l4 + 8));
$l7 = (namespace\__loadI64($l4 + 16));
namespace\__store24($l1, (namespace\__loadI64($l4 + 24)), $l7, $l5);
B45:
$l9 = ($l5 + ((($l10 * 56) & 0xFFFFFFFF))) & 0xFFFFFFFF;
namespace\__storeF64($l9 + 16, $l11);
namespace\__storeF64($l9 + 8, $l12);
namespace\__storeI328($l9, 0);
continue 1;
B26:
$t12 = namespace\__loadF64($l9 + 16);
$l11 = $l3 + $t12;
$t13 = namespace\__loadF64($l9 + 8);
$l12 = $l2 + $t13;
if (((((int)(((namespace\__loadI64($l1 + 16)) === 0))) === 0))) { goto B74; }
namespace\__store24($l4 + 8, 0, $l7, $l5);
F2074::run(($l4 + 8) & 0xFFFFFFFF, $l7, $l7);
$l5 = (namespace\__loadI32($l4 + 8));
$l7 = (namespace\__loadI64($l4 + 16));
namespace\__store24($l1, (namespace\__loadI64($l4 + 24)), $l7, $l5);
B74:
$l9 = ($l5 + ((($l10 * 56) & 0xFFFFFFFF))) & 0xFFFFFFFF;
namespace\__storeF64($l9 + 16, $l11);
namespace\__storeF64($l9 + 8, $l12);
namespace\__storeI328($l9, 1);
continue 1;
B25:
$t19 = namespace\__loadF64($l9 + 48);
$l11 = $l3 + $t19;
$t20 = namespace\__loadF64($l9 + 40);
$l12 = $l2 + $t20;
$t21 = namespace\__loadF64($l9 + 32);
$l13 = $l3 + $t21;
$t22 = namespace\__loadF64($l9 + 24);
$l14 = $l2 + $t22;
$t23 = namespace\__loadF64($l9 + 16);
$l15 = $l3 + $t23;
$t24 = namespace\__loadF64($l9 + 8);
$l16 = $l2 + $t24;
if (((((int)(((namespace\__loadI64($l1 + 16)) === 0))) === 0))) { goto B111; }
namespace\__store24($l4 + 8, 0, $l7, $l5);
F2074::run(($l4 + 8) & 0xFFFFFFFF, $l7, $l7);
$l5 = (namespace\__loadI32($l4 + 8));
$l7 = (namespace\__loadI64($l4 + 16));
namespace\__store24($l1, (namespace\__loadI64($l4 + 24)), $l7, $l5);
B111:
$l9 = ($l5 + ((($l10 * 56) & 0xFFFFFFFF))) & 0xFFFFFFFF;
namespace\__storeF64($l9 + 48, $l11);
namespace\__storeF64($l9 + 40, $l12);
namespace\__storeF64($l9 + 32, $l13);
namespace\__storeF64($l9 + 24, $l14);
namespace\__storeF64($l9 + 16, $l15);
namespace\__storeF64($l9 + 8, $l16);
namespace\__storeI328($l9, 2);
continue 1;
B24:
break;
}
namespace\__storeI64($l0 + 16, (namespace\__loadI64($l1 + 16)));
namespace\__storeI64($l0 + 8, (namespace\__loadI64($l1 + 8)));
namespace\__storeI64($l0, (namespace\__loadI64($l1)));
$__bloodpdfEngineG0 = ($l4 + 32) & 0xFFFFFFFF;
}
}
