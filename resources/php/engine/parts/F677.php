<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F677 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineG0;
$l5 = 0.0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l4 = ($__bloodpdfEngineG0 - 32) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l4;
if (((namespace\__loadI32($l0 + 3224)))) { goto B10; }
$l5 = (namespace\__loadF64($l2));
$t3 = namespace\f464($l0);
if (((((int)((($l3 + $l5) <= ($t3 + (0.02))))) === 0))) { goto B10; }
$t5 = namespace\__loadF64($l0 + 3144);
namespace\__storeF64($l0 + 3144, $l5 + $t5);
$l6 = (namespace\__loadI64($l1 + 8));
$l7 = namespace\__add64(((((1 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN))) ? $l6 : 1), -1);
$l8 = (namespace\__loadI32($l1));
$l9 = 440;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l7 === 0))) { goto B27; }
$t9 = namespace\__loadF64((($l8 + $l9) & 0xFFFFFFFF));
$l3 = $l5 + $t9;
if ((((namespace\__loadI64($l1 + 16)) !== 0))) { goto B34; }
namespace\__store24($l4 + 8, 0, $l6, $l8);
F730::run(($l4 + 8) & 0xFFFFFFFF, $l6, $l6, 834448785);
$l8 = (namespace\__loadI32($l4 + 8));
$l6 = (namespace\__loadI64($l4 + 16));
namespace\__store24($l1, (namespace\__loadI64($l4 + 24)), $l6, $l8);
B34:
namespace\__storeF64((($l8 + $l9) & 0xFFFFFFFF), $l3);
$l7 = (\is_int($v64 = $l7 + -1) ? $v64 : namespace\__add64($l7, -1));
$l9 = ($l9 + 264) & 0xFFFFFFFF;
continue 1;
}
B27:
$l8 = (namespace\__loadI32($l0 + 3000));
$l9 = 168;
$l7 = (namespace\__loadI64($l0 + 3008));
$l6 = $l7;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l7 === 0))) { goto B10; }
$t18 = namespace\__loadF64((($l8 + $l9) & 0xFFFFFFFF));
$l3 = $l5 + $t18;
if ((((namespace\__loadI64($l0 + 3016)) !== 0))) { goto B71; }
namespace\__store24($l4 + 8, 0, $l6, $l8);
F783::run(($l4 + 8) & 0xFFFFFFFF, $l6, $l6, 834448785);
$l8 = (namespace\__loadI32($l4 + 8));
$l6 = (namespace\__loadI64($l4 + 16));
namespace\__store24($l0 + 3000, (namespace\__loadI64($l4 + 24)), $l6, $l8);
B71:
namespace\__storeF64((($l8 + $l9) & 0xFFFFFFFF), $l3);
$l7 = (\is_int($v64 = $l7 + -1) ? $v64 : namespace\__add64($l7, -1));
$l9 = ($l9 + 240) & 0xFFFFFFFF;
continue 1;
}
B10:
namespace\__storeI64($l2, 0);
$__bloodpdfEngineG0 = ($l4 + 32) & 0xFFFFFFFF;
}
}
