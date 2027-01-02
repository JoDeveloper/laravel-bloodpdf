<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2855 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5) {
$t0 = namespace\__loadI32($l0);
$t1 = namespace\__loadI32($l1);
$t2 = ($t0 + $l4) & 0xFFFFFFFF;
$l4 = $t1;
$l6 = ($t2 + $l4) & 0xFFFFFFFF;
$t3 = namespace\__loadI32($l2);
$t4 = namespace\__loadI32($l3);
$t5 = ($l6 + $l5) & 0xFFFFFFFF;
$l5 = namespace\__rotl32(($t4 ^ $l6), 16);
$l6 = ($t3 + $l5) & 0xFFFFFFFF;
$l4 = namespace\__rotl32(($l6 ^ $l4), 20);
$l7 = ($t5 + $l4) & 0xFFFFFFFF;
namespace\__storeI32($l0, $l7);
$l0 = namespace\__rotl32(($l7 ^ $l5), 24);
namespace\__storeI32($l3, $l0);
$l0 = ($l0 + $l6) & 0xFFFFFFFF;
namespace\__storeI32($l2, $l0);
namespace\__storeI32($l1, namespace\__rotl32(($l0 ^ $l4), 25));
}
}
