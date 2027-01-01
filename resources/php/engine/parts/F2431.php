<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2431 {
public static function run($l0, $l1, $l2) {
$l3 = 12;
$t0 = $l2;
if ($t0 === 0) { goto B4; } elseif ($t0 === 1) { goto B2; } else { goto B3; }
B4:
namespace\__storeF64($l0, (namespace\__loadF64($l1)));
$l3 = 13;
goto B2;
B3:
namespace\__storeI32($l0 + 8, (namespace\__loadI32($l1 + 8)));
$l3 = 14;
B2:
$t3 = namespace\__loadI328U((($l1 + $l3) & 0xFFFFFFFF));
namespace\__storeI328((($l0 + $l3) & 0xFFFFFFFF), $t3);
}
}
