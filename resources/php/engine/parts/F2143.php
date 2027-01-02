<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2143 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineG0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l12 = 0;
$l13 = 0;
$l14 = 0;
$l15 = 0;
$l16 = 0;
$l17 = 0;
$l18 = 0;
$l19 = 0;
$l20 = 0;
$l21 = 0;
$l22 = 0;
$l7 = ($__bloodpdfEngineG0 - 48) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l7;
F597::run(($l7 + 8) & 0xFFFFFFFF, ($l1 + 3352) & 0xFFFFFFFF, $l2);
$l8 = 0;
$l9 = 0;
$l10 = (namespace\__loadI64($l7 + 8));
if (((($l10 & 255) !== 1))) { goto B23; }
F2146::run(($l7 + 24) & 0xFFFFFFFF, $l1);
$l8 = (($l10 >> 32) & 4294967295);
$t2 = namespace\__loadI64($l1 + 4576);
if (((($l8 ^ \PHP_INT_MIN) < ($t2 ^ \PHP_INT_MIN)))) { goto B29; }
namespace\f48(836247697, 12);
namespace\__trap();
B29:
$l11 = (namespace\__loadI32($l7 + 24));
$l12 = (namespace\__loadI64($l7 + 32));
$l13 = (($l12 === 0)) ? 1299584 : $l11;
$l14 = (\is_int($v64 = $l12 + 1) ? $v64 : namespace\__add64($l12, 1));
$l15 = ((namespace\__loadI32($l1 + 4568)) + (namespace\__mul32((($l8 & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF;
$l10 = (namespace\__loadI64($l15 + 8));
$l8 = 0;
$l16 = $l6 & 1;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l8 === $l10))) { goto B52; }
$l2 = ($l8 & 0xFFFFFFFF);
$l9 = (\is_int($v64 = $l8 + 1) ? $v64 : namespace\__add64($l8, 1));
$l8 = $l9;
$l2 = ((namespace\__loadI32($l15)) + (($l2 << (6 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
if ((((namespace\__loadI32($l2 + 48)) !== $l3))) { continue 1; }
$l8 = $l9;
if ((((namespace\__loadF64($l2 + 24)) != $l4))) { continue 1; }
$l8 = $l9;
if ((((namespace\__loadF64($l2 + 32)) != $l5))) { continue 1; }
$l8 = $l9;
$t16 = namespace\__loadI328U($l2 + 56);
if ((($l16 !== $t16))) { continue 1; }
$l8 = $l9;
$t18 = namespace\__loadI328U($l2 + 57);
$t19 = namespace\__loadI328U($l1 + 5005);
if ((($t18 !== $t19))) { continue 1; }
$l8 = $l9;
$t21 = namespace\__loadI32($l2 + 52);
$t22 = namespace\__loadI32($l1 + 4944);
if ((($t21 !== $t22))) { continue 1; }
$l17 = (namespace\__loadI64($l2 + 8));
$l6 = (int)(($l17 === 0));
if (($l6)) { goto B86; }
if ((($l17 !== $l12))) { goto B86; }
$t27 = namespace\__loadI32($l2);
$l6 = ($l6) ? 1299584 : $t27;
$l8 = $l14;
$l18 = $l13;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l8 = (\is_int($v64 = $l8 + -1) ? $v64 : namespace\__add64($l8, -1));
if ((($l8 === 0))) { goto B85; }
$l19 = ($l6 + 16) & 0xFFFFFFFF;
$l20 = ($l18 + 16) & 0xFFFFFFFF;
$t29 = namespace\__loadF64($l6);
$t30 = namespace\__loadF64($l18);
if ((($t29 != $t30))) { goto B51; }
$l21 = ($l18 + 8) & 0xFFFFFFFF;
$l22 = ($l6 + 8) & 0xFFFFFFFF;
$l6 = $l19;
$l18 = $l20;
$t32 = namespace\__loadF64($l22);
$t33 = namespace\__loadF64($l21);
if ((($t32 == $t33))) { continue 1; }
goto B51;
}
B86:
$l8 = $l9;
if ((($l17 !== $l12))) { continue 1; }
B85:
if ((((namespace\__loadI64($l7 + 40)) === 0))) { goto B124; }
namespace\f80($l11);
B124:
$l9 = (namespace\__loadI64($l2 + 40));
$l8 = 1;
goto B23;
B52:
if (((((int)(((namespace\__loadI64($l7 + 40)) === 0))) === 0))) { goto B135; }
$l8 = 0;
$l9 = 0;
goto B23;
B135:
namespace\f80($l11);
$l9 = 0;
$l8 = 0;
goto B23;
B51:
$l8 = $l9;
continue 1;
}
B23:
namespace\__storeI64($l0, $l8);
namespace\__storeI64($l0 + 8, $l9);
$__bloodpdfEngineG0 = ($l7 + 48) & 0xFFFFFFFF;
}
}
