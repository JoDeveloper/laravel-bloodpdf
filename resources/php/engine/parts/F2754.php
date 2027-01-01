<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2754 {
public static function run($l0, $l1) {
global $__bloodpdfEngineG0;
$l2 = ($__bloodpdfEngineG0 - 16) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l2;
F2755::run($l2, $l0, $l1);
$t0 = namespace\__loadF64($l2);
$t1 = namespace\__loadF64($l2 + 8);
$l1 = (F2756::run((\unpack('q', \pack('e', ($l1 + (6755399441055744.0))))[1]) & 3, $t0, $t1));
$__bloodpdfEngineG0 = ($l2 + 16) & 0xFFFFFFFF;
return $l1;
}
}
