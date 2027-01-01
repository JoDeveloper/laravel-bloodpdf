<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2501 {
public static function run($l0, $l1, $l2, $l3, $l4) {
$l6 = 0;
$l5 = $l3 - $l1;
$t0 = $l5 * $l5;
$l5 = $l4 - $l2;
if (((((int)((($t0 + ($l5 * $l5)) > (1.0E-8)))) === 0))) { goto B2; }
$l6 = (namespace\f281($l0, 72, 2188456909));
namespace\__storeI64($l6 + 16, 0);
namespace\__storeF64($l6 + 8, $l2);
namespace\__storeF64($l6, $l1);
namespace\__storeI328($l6 + 64, 0);
namespace\__storeI64($l6 + 24, 0);
namespace\__storeI64($l6 + 32, 0);
namespace\__storeI64($l6 + 40, 0);
namespace\__storeF64($l6 + 56, $l4);
namespace\__storeF64($l6 + 48, $l3);
$t3 = namespace\__loadI64($l0 + 8);
namespace\__storeI64($l0 + 8, (\is_int($v64 = $t3 + 1) ? $v64 : namespace\__add64($t3, 1)));
B2:
}
}
