<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2812 {
public static function run($l0, $l1, $l2) {
$l3 = namespace\__rotl64((namespace\__mul64($l1, -3276141747490816367)), 60);
$l4 = (int)((($l3 ^ \PHP_INT_MIN) < (1844674407370956 ^ \PHP_INT_MIN)));
$l1 = ($l4) ? $l3 : $l1;
$l3 = namespace\__rotl64((namespace\__mul64($l1, -8116567392432202711)), 62);
$l5 = (int)((($l3 ^ \PHP_INT_MIN) < (184467440737095517 ^ \PHP_INT_MIN)));
$l1 = ($l5) ? $l3 : $l1;
$l3 = namespace\__rotl64((namespace\__mul64($l1, -3689348814741910323)), 63);
$l6 = (int)(namespace\__ltu64($l3, 1844674407370955162));
namespace\__storeI64($l0, ($l6) ? $l3 : $l1);
namespace\__storeI64($l0 + 8, namespace\__add64((namespace\__add64((namespace\__add64((($l4) ? 4 : 0), $l2)), (($l5) ? 2 : 0))), $l6));
}
}
