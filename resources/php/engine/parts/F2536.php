<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2536 {
public static function run($l0) {
$l1 = (namespace\__loadI64($l0 + 16));
$t1 = namespace\__loadI64($l0 + 8);
$l2 = namespace\__add64(((($l1 < -6917529027641081856)) ? (((($l1 >> 56) & 255)) & 31) : $t1), -5);
if ((((3 ^ \PHP_INT_MIN) < ($l2 ^ \PHP_INT_MIN)))) { goto B2; }
$t3 = ($l2 & 0xFFFFFFFF);
if ($t3 === 0) { goto B10; } elseif ($t3 === 1) { goto B2; } elseif ($t3 === 2) { goto B2; } elseif ($t3 === 3) { goto B9; } else { goto B10; }
B10:
$t4 = namespace\__loadI32($l0);
if (((namespace\f21((($l1 < -6917529027641081856)) ? $l0 : $t4, 1058631, 5)))) { goto B2; }
goto B1;
B9:
$t7 = namespace\__loadI32($l0);
if ((((namespace\__loadI64(((($l1 < -6917529027641081856)) ? $l0 : $t7))) === 7018141357218227572))) { goto B1; }
B2:
$s0 = 0;
return $s0;
B1:
return 1;
}
}
