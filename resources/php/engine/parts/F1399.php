<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1399 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l8 = 0;
$l9 = 0.0;
$l10 = 0;
$l11 = 0;
$l12 = 0.0;
$l13 = 0;
$l14 = 0.0;
$l7 = ($__bloodpdfEngineG0 - 928) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l7;
if (((((($l1 + 4294967295) & 0xFFFFFFFF) & 255) > 1))) { goto B14; }
namespace\__storeI328($l7 + 400, 0);
namespace\__storeI328($l7, 0);
namespace\__storeI328($l7 + 320, 0);
namespace\__storeI328($l7 + 480, 0);
namespace\__storeI328($l7 + 160, 0);
$l8 = ($l7 + 520) & 0xFFFFFFFF;
namespace\__fill($__bloodpdfEngineM, $l8, 0, 48);
namespace\__storeI32($l7 + 607, 0);
namespace\__storeI64($l7 + 600, 0);
namespace\__storeI3216($l7 + 611, 0);
namespace\__storeI64($l7 + 568, 4607182418800017408);
namespace\__storeI328($l7 + 613, 0);
namespace\__storeI64($l7 + 592, 4607182418800017408);
namespace\__storeI64($l7 + 584, 4607182418800017408);
namespace\__storeI64($l7 + 576, 0);
namespace\__storeI64($l7 + 920, 4607182418800017408);
namespace\__storeI64($l7 + 912, 4604544271217802189);
namespace\__storeI64($l7 + 904, 0);
namespace\__storeI64($l7 + 896, -4618827765636973619);
namespace\__storeI64($l7 + 888, -4616189618054758400);
namespace\__storeI64($l7 + 880, -4618827765636973619);
namespace\__storeI64($l7 + 872, 0);
namespace\__storeI64($l7 + 864, 4604544271217802189);
namespace\__storeI64($l7 + 856, 4607182418800017408);
namespace\__storeI64($l7 + 848, 0);
namespace\__storeI64($l7 + 840, -4618827765636973619);
namespace\__storeI64($l7 + 832, -4616189618054758400);
namespace\__storeI64($l7 + 824, -4618827765636973619);
namespace\__storeI64($l7 + 816, 0);
namespace\__storeI64($l7 + 808, 4604544271217802189);
namespace\__storeI64($l7 + 800, 4607182418800017408);
namespace\__storeI64($l7 + 792, 4604544271217802189);
namespace\__storeI64($l7 + 784, 0);
namespace\__storeF64($l7 + 744, $l3);
namespace\__storeF64($l7 + 736, $l2 + $l4);
namespace\__storeI328($l7 + 728, 0);
F1400::run($l8, ($l7 + 728) & 0xFFFFFFFF);
namespace\__storeI328($l7 + 672, 2);
$l9 = $l4 * (0.265216489839544);
$l10 = ((($l7 + 856) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF;
$l11 = ((($l7 + 784) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF;
$l5 = 1.0;
$l12 = 0.0;
$l13 = 8;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l13 === 0))) { goto B13; }
namespace\__storeF64($l7 + 688, ($l9 * $l5) + ($l3 + ($l4 * $l12)));
namespace\__storeF64($l7 + 680, ($l2 + ($l4 * $l5)) - ($l9 * $l12));
$l5 = (namespace\__loadF64($l10));
$l12 = (namespace\__loadF64($l11));
$l14 = $l3 + ($l4 * $l12);
namespace\__storeF64($l7 + 720, $l14);
namespace\__storeF64($l7 + 704, $l14 - ($l9 * $l5));
$l14 = $l2 + ($l4 * $l5);
namespace\__storeF64($l7 + 712, $l14);
namespace\__storeF64($l7 + 696, $l14 + ($l9 * $l12));
F1400::run($l8, ($l7 + 672) & 0xFFFFFFFF);
$l13 = (\is_int($v64 = $l13 + -1) ? $v64 : namespace\__add64($l13, -1));
$l10 = ($l10 + 8) & 0xFFFFFFFF;
$l11 = ($l11 + 8) & 0xFFFFFFFF;
continue 1;
}
B14:
F1401::run($l0, $l2 - $l4, $l3 - $l4, $l5, $l5, 0.0, $l6);
goto B12;
B13:
namespace\__storeI328($l7 + 616, 3);
F1400::run($l8, ($l7 + 616) & 0xFFFFFFFF);
if (((($l1 & 255) === 1))) { goto B90; }
namespace\__storeI32($l7 + 606, $l6);
namespace\__storeI328($l7 + 605, 1);
namespace\__storeI64($l7 + 568, 4604930618986332160);
goto B89;
B90:
namespace\__storeI32($l7 + 601, $l6);
namespace\__storeI328($l7 + 600, 1);
B89:
F1402::run($l0, $l7);
B12:
$__bloodpdfEngineG0 = ($l7 + 928) & 0xFFFFFFFF;
}
}
