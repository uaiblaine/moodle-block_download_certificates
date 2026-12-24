# GZ_written_batch: A batch whose offset was not written is added to the archive again.
s#\$offset = max\(\$offset, task_storage::read_progress\(\$taskid\)\);##s;
