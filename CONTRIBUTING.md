# Contributing

## Adding a lesson

A lesson is the result of a course, so its code and the text of the course say the same thing.

1. Create a feature branch from `main`.
2. Change the application in the folder of its path, and keep its `README.md` up to date.
3. Pin each new tool and package to an exact version.
4. Run the tests.
5. Add the tag and the subject of the lesson to the [README](README.md).
6. Commit the lesson, and create the pull request, which can hold several lessons.

The owner puts the tag on the last commit of the lesson, when the pipeline has passed on it:

```bash
git tag <path>-<number>-<subject> <commit>
git push origin <path>-<number>-<subject>
```

## Fixing a lesson

A published tag never moves, because a course was tested with its code.

1. Fix the code on `main`, with a pull request.
2. When the course needs the fix too, make the same fix on a branch that starts from the tag of the lesson.
3. Put a new tag on that branch, with a revision at its end, such as `dotnet-01-csharp-types-r2`.
4. Change the address in the course that starts from this tag.

## Pipeline

The pipeline checks the Markdown and YAML files on each pull request, then the format, the build and the tests of each path.
