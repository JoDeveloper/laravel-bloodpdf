<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F663 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineTicks;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0.0;
$l4 = 16;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l5 = 0;
if ((($l4 === 0))) { goto B10; }
$l6 = (namespace\__loadI328U($l0 + 106));
if (((F643::run($l6)) & 1)) { goto B10; }
$t4 = namespace\__loadI64($l1 + 264);
$l7 = (namespace\__loadI32($l0 + 84));
if ((!(($l7 ^ \PHP_INT_MIN) < ($t4 ^ \PHP_INT_MIN)))) { goto B9; }
$l7 = ((namespace\__loadI32($l1 + 256)) + ((($l7 * 3152) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if ((((namespace\__loadI328U($l7 + 3108)) === 2))) { goto B10; }
if (((F164::run($l7)) & 1)) { goto B10; }
if ((((namespace\__loadI64((($l7 + 1960) & 0xFFFFFFFF))) !== 0))) { goto B10; }
if (((F599::run($l7)) & 1)) { goto B10; }
if ((((namespace\__loadF64($l7 + 2816)) < (0.999)))) { goto B10; }
if ((((namespace\__loadI328U($l7 + 3062)) === 0))) { goto B43; }
if (((F636::run($l0, $l1, ($l7 + 2360) & 0xFFFFFFFF)) & 1)) { goto B10; }
B43:
$l5 = 1;
$l8 = (namespace\__loadI64($l0 + 40));
if ((((1 ^ \PHP_INT_MIN) < ($l8 ^ \PHP_INT_MIN)))) { goto B10; }
if ((($l8 !== 1))) { goto B56; }
$l4 = ($l4 + 4294967295) & 0xFFFFFFFF;
$l0 = (namespace\__loadI32($l0 + 32));
continue 1;
B56:
break;
}
if (($l6 & 255)) { goto B66; }
if ((((namespace\__loadI3216U($l0 + 104)) === 0))) { goto B10; }
if ((((namespace\__loadI328U($l7 + 3074)) !== 1))) { goto B73; }
$t31 = namespace\__loadF64($l7 + 2832);
$t32 = namespace\__loadF64($l7 + 2840);
$l9 = $t31 * $t32;
goto B72;
B73:
$l9 = (namespace\__loadF64($l7 + 2840));
B72:
$l7 = (namespace\__loadI32($l0 + 88));
if ((!(($l7 ^ \PHP_INT_MIN) < ($l3 ^ \PHP_INT_MIN)))) { goto B8; }
$l5 = 1;
$t36 = namespace\__loadF64($l0 + 24);
$l7 = ($l2 + ((($l7 * 96) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$t37 = namespace\__loadF64($l7 + 48);
$t38 = namespace\__loadF64($l7 + 80);
$t39 = namespace\__loadF64($l7 + 32);
$t40 = namespace\__loadF64($l7 + 64);
if ((($t36 > (($t37 + ($t38 + ($l9 + ($t39 + $t40)))) + (0.5))))) { goto B10; }
B66:
$l5 = 0;
B10:
$s0 = $l5;
return $s0;
B9:
namespace\f48(2034518449, 13);
namespace\__trap();
B8:
namespace\f48(2034518449, 108);
namespace\__trap();
}
}
