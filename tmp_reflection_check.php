<?php
class TmpTarget {
    public $scalar;
}

$r = new ReflectionProperty(TmpTarget::class, 'scalar');
try {
    $r->setRawValue(new TmpTarget(), 1);
    echo "raw ok\n";
} catch (Throwable $e) {
    echo get_class($e), ': ', $e->getMessage(), PHP_EOL;
}
try {
    $r->setValue(new TmpTarget(), 1);
    echo "value ok\n";
} catch (Throwable $e) {
    echo get_class($e), ': ', $e->getMessage(), PHP_EOL;
}
