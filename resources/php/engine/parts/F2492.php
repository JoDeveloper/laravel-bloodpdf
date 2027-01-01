<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2492 {
public static function run($l0, $l1, $l2, $l3, $l4) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineG0;
$l8 = 0;
$l9 = 0;
$l5 = ($__bloodpdfEngineG0 - 32) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l5;
$l6 = $l1 & 255;
$l7 = $l2 & 255;
namespace\f97(($l5 + 8) & 0xFFFFFFFF, namespace\__add64((namespace\__add64((namespace\__add64($l4, ($l6 << (8 & 63)))), ($l7 << (8 & 63)))), 48));
namespace\f98(($l5 + 8) & 0xFFFFFFFF, 1088846, 4);
F697::run(($l5 + 8) & 0xFFFFFFFF, 0);
namespace\f99(($l5 + 8) & 0xFFFFFFFF, $l1);
namespace\f99(($l5 + 8) & 0xFFFFFFFF, $l2);
namespace\f99(($l5 + 8) & 0xFFFFFFFF, 2);
namespace\f99(($l5 + 8) & 0xFFFFFFFF, 0);
F697::run(($l5 + 8) & 0xFFFFFFFF, 256);
F697::run(($l5 + 8) & 0xFFFFFFFF, 0);
F697::run(($l5 + 8) & 0xFFFFFFFF, 0);
F697::run(($l5 + 8) & 0xFFFFFFFF, 0);
F697::run(($l5 + 8) & 0xFFFFFFFF, 256);
F697::run(($l5 + 8) & 0xFFFFFFFF, 0);
F697::run(($l5 + 8) & 0xFFFFFFFF, 0);
F697::run(($l5 + 8) & 0xFFFFFFFF, 0);
F697::run(($l5 + 8) & 0xFFFFFFFF, 256);
$l8 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l8 === $l6))) { goto B29; }
$l9 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l9 === 256))) { goto B28; }
namespace\f99(($l5 + 8) & 0xFFFFFFFF, ($l9 & 0xFFFFFFFF));
$l9 = (\is_int($v64 = $l9 + 1) ? $v64 : namespace\__add64($l9, 1));
continue 1;
}
B29:
namespace\f213(($l5 + 8) & 0xFFFFFFFF, $l3, $l4);
$l8 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l8 === $l7))) { goto B47; }
$l9 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l9 === 256))) { goto B46; }
namespace\f99(($l5 + 8) & 0xFFFFFFFF, ($l9 & 0xFFFFFFFF));
$l9 = (\is_int($v64 = $l9 + 1) ? $v64 : namespace\__add64($l9, 1));
continue 1;
}
B47:
namespace\__storeI64($l0 + 16, (namespace\__loadI64($l5 + 24)));
namespace\__storeI64($l0 + 8, (namespace\__loadI64($l5 + 16)));
namespace\__storeI64($l0, (namespace\__loadI64($l5 + 8)));
$__bloodpdfEngineG0 = ($l5 + 32) & 0xFFFFFFFF;
return;
B46:
$l8 = (\is_int($v64 = $l8 + 1) ? $v64 : namespace\__add64($l8, 1));
continue 1;
}
B28:
$l8 = (\is_int($v64 = $l8 + 1) ? $v64 : namespace\__add64($l8, 1));
continue 1;
}
}
}
