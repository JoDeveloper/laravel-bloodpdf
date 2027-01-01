<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2104 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7) {
$l8 = 0.0;
if ((($l4 <= $l2))) { goto B3; }
if ((($l5 <= (0.0)))) { goto B3; }
if ((((namespace\__loadI328U($l1 + 36)) === 0))) { goto B2; }
if (((((F104::run(($l1 + 32) & 0xFFFFFFFF, $l6)) & 1) === 0))) { goto B2; }
$t6 = namespace\__loadF64($l1 + 8);
if (((((int)(((\abs(($l3 - $t6))) < (0.001)))) === 0))) { goto B2; }
$t8 = namespace\__loadF64($l1 + 24);
if (((((int)(((\abs(($l5 - $t8))) < (0.001)))) === 0))) { goto B2; }
$l8 = (namespace\__loadF64($l1 + 16));
if (((((int)(($l4 >= $l8))) === 0))) { goto B2; }
if (((((int)(($l2 <= ($l8 + (0.01))))) === 0))) { goto B2; }
namespace\__storeF64($l1 + 16, $l4);
B3:
return;
B2:
F2105::run($l0, $l1, $l7);
namespace\__storeF64($l1 + 24, $l5);
namespace\__storeF64($l1 + 16, $l4);
namespace\__storeF64($l1 + 8, $l3);
namespace\__storeF64($l1, $l2);
namespace\__storeI328($l1 + 36, 1);
namespace\__storeI32($l1 + 32, (namespace\__loadI32($l6)));
}
}
